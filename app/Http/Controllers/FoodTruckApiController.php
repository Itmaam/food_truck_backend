<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\FoodTruck;
use App\Models\FoodTruckImage;
use App\Models\FoodTruckMenu;
use App\Models\FoodTruckMenuItem;
use App\Models\SubCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Services\NotificationService;

class FoodTruckApiController extends Controller
{

    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    // Helper function to parse IDs from various input formats
    protected function parseIds($input)
    {
        if (empty($input)) {
            return [];
        }

        // Handle JSON-encoded array like "[1,2]"
        if (is_string($input) && str_starts_with($input, '[')) {
            $ids = json_decode($input, true) ?: [];
        }
        // Handle comma-separated string like "1,2,3"
        else {
            $ids = explode(',', $input);
        }

        // Convert to integers and filter invalid values
        return array_filter(array_map('intval', $ids));
    }
    public function list(Request $request){
        if($request->has('search')){
            $foodTrucksQ = FoodTruck::where('status', 1);

            return $foodTrucksQ->where('name','like','%'.$request->search.'%')->get();
        }

        return [];
    }
    public function nearby(Request $request)
    {

        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'category' => 'sometimes|string',
            'sub_category' => 'sometimes|string',
            'types' => 'sometimes|string',
        ]);

        $foodTrucksQ = FoodTruck::where('status', 1);

        // In your controller method
        if ($request->has('category')) {
            $categories = $this->parseIds($request->input('category'));

            if (!empty($categories)) {
                $foodTrucksQ->ByCategories($categories);
            }
        }

        if ($request->has('sub_category')) {
            $subCategories = $this->parseIds($request->input('sub_category'));

            if (!empty($subCategories)) {
                $foodTrucksQ->BySubCategories($subCategories);
            }
        }

        // For combined filtering
        if ($request->has('category') && $request->has('sub_category')) {
            $categories = $this->parseIds($request->input('category'));
            $subCategories = $this->parseIds($request->input('sub_category'));

            if (!empty($categories) || !empty($subCategories)) {
                $foodTrucksQ->ByCategoriesAndSubCategories($categories, $subCategories);
            }
        }

        // filter by types
        if ($request->has('types')) {
            $types = $this->parseIds($request->input('types'));
            if (!empty($types)) {
                $foodTrucksQ->whereIn('restaurant_type', $types);
            }
        }

        // Ensure lat and lng are cast to float for calculations if your nearby scope needs it
        $latitude = (float)$request->lat;
        $longitude = (float)$request->lng;

        $res = $foodTrucksQ->nearby($latitude, $longitude)->with('images')->get();

        return response()->json($res);
    }
    public function myTrucks(Request $request)
    {
        $user = User::with('foodTrucks')->findorfail($request->user()->id);

        return response()->json($user->foodTrucks()->get());
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required',
            'phone' => 'required|string|max:20',
            'website' => 'nullable|url|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'categories' => 'required|array',
            //'categories.*' => 'exists:categories,id',
            'sub_categories' => 'required|array',
            //'sub_categories.*' => 'exists:sub_categories,id',
            'menu_items' => 'required|array',
            'menu_items.*.name' => 'required|string|max:255',
            'menu_items.*.description' => 'nullable|string',
            'working_hours' => 'required|array',

        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            // Create food truck
            $foodTruck = FoodTruck::create([
                'name' => $request->name,
                'user_id' => $request->user()->id,
                'description' => $request->description,
                'phone' => $request->phone,
                'website' => $request->website,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'restaurant_type' => $request->type,
            ]);

            // Attach categories and subcategories
            $foodTruck->categories()->attach($request->categories);
            $foodTruck->subCategories()->attach($request->sub_categories);

            // Create menu items without images first
            foreach ($request->menu_items as $menuItemData) {
                FoodTruckMenu::create([
                    'food_truck_id' => $foodTruck->id,
                    'name' => $menuItemData['name'],
                    'description' => $menuItemData['description'] ?? null,
                ]);
            }

            // Handle image upload if any (from separate request)

            if ($request->has('working_hours')) {
                $workingHours = collect($request->working_hours)->map(function ($hours) use ($foodTruck) {
                    return [
                        'food_truck_id' => $foodTruck->id,
                        'day' => $hours['day'],
                        'opening_time' => $hours['opening_time'],
                        'closing_time' => $hours['closing_time'],
                        'is_closed' => $hours['is_closed'] ?? false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                })->toArray();

                $foodTruck->workingHours()->insert($workingHours);
            }

            DB::commit();

            return response()->json($foodTruck->load(['categories', 'workingHours', 'subCategories', 'menuItems', 'images']), 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to create food truck: ' . $e->getMessage()], 500);
        }
    }

    public function uploadMenuItemImage(Request $request, $id, $menuItemId)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:' . (10 * 1024),
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $menuItem = FoodTruckMenu::findOrFail($menuItemId);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu_items', 'public');
            $menuItem->update(['image' => $imagePath]);
        }

        return response()->json($menuItem);
    }

    public function show($id)
    {
        $foodTruck = FoodTruck::with(['categories', 'workingHours', 'subCategories', 'menuItems', 'images'])
            ->findOrFail($id);

        return response()->json($foodTruck);
    }

    public function update(Request $request, $id)
    {
        $foodTruck = FoodTruck::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required',
            'phone' => 'required|string|max:20',
            'website' => 'nullable|url|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'sub_categories' => 'required|array',
            'sub_categories.*' => 'exists:sub_categories,id',
            'menu_items' => 'required|array',
            'menu_items.*.id' => 'nullable|exists:food_truck_menus,id', // Allow for new items without ID
            'menu_items.*.name' => 'required|string|max:255',
            'menu_items.*.description' => 'nullable|string',
            'working_hours' => 'required|array',

        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            //send notification about location changes
            if (($request->latitude !== $foodTruck->latitude) || ($request->longitude !== $foodTruck->longitude)) {
                $favorites = Favorite::where('food_truck_id', $foodTruck->id)->get();
                foreach ($favorites as $favorite) {
                    $user = User::find($favorite->user_id);
                    $title = "Location is changed";
                    $body = $foodTruck->name . " Location is changed";
                    $data =  [
                        'route' => '/view_activity/' . $foodTruck->id
                    ];
                    $user->notifications()->create([
                        'type' => "LOCATION_CHANGE",
                        'data' => [
                            'title' => $title,
                            'body' => $body,
                            'data' => $data
                        ]
                    ]);

                    $this->notificationService->sendNotificationToUser($user, $title, $body, $data);
                }
            }

            // Update food truck
            $foodTruck->update([
                'name' => $request->name,
                'description' => $request->description,
                'phone' => $request->phone,
                'website' => $request->website,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'restaurant_type' => $request->type,
            ]);

            // Sync categories and subcategories
            $foodTruck->categories()->sync($request->categories);
            $foodTruck->subCategories()->sync($request->sub_categories);

            // Get existing menu item IDs for comparison
            $existingMenuItemIds = $foodTruck->menuItems()->pluck('id')->toArray();
            $updatedMenuItemIds = [];

            // Process menu items
            foreach ($request->menu_items as $menuItemData) {
                if (isset($menuItemData['id']) && in_array($menuItemData['id'], $existingMenuItemIds)) {
                    // Update existing menu item
                    $menuItem = FoodTruckMenu::find($menuItemData['id']);
                    $menuItem->update([
                        'name' => $menuItemData['name'],
                        'description' => $menuItemData['description'] ?? null,
                    ]);
                    $updatedMenuItemIds[] = $menuItemData['id'];
                } else {
                    // Create new menu item
                    $newMenuItem = FoodTruckMenu::create([
                        'food_truck_id' => $foodTruck->id,
                        'name' => $menuItemData['name'],
                        'description' => $menuItemData['description'] ?? null,
                    ]);
                    $updatedMenuItemIds[] = $newMenuItem->id;
                }
            }

            // Delete menu items that weren't included in the request
            $itemsToDelete = array_diff($existingMenuItemIds, $updatedMenuItemIds);
            if (!empty($itemsToDelete)) {
                FoodTruckMenu::whereIn('id', $itemsToDelete)->delete();
            }

            if ($request->has('working_hours')) {
                $foodTruck->workingHours()->delete(); // Delete existing hours

                $workingHours = collect($request->working_hours)->map(function ($hours) use ($foodTruck) {
                    return [
                        'food_truck_id' => $foodTruck->id,
                        'day' => $hours['day'],
                        'opening_time' => $hours['opening_time'],
                        'closing_time' => $hours['closing_time'],
                        'is_closed' => $hours['is_closed'] ?? false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                })->toArray();

                $foodTruck->workingHours()->insert($workingHours);
            }

            DB::commit();

            return response()->json($foodTruck->load(['categories', 'workingHours', 'subCategories', 'menuItems', 'images']));
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to update food truck: ' . $e->getMessage()], 500);
        }
    }
    public function destroy($id)
    {
        $foodTruck = FoodTruck::findOrFail($id);
        $foodTruck->delete();

        return response()->json(['message' => 'Food truck deleted successfully']);
    }

    public function getCategories($id)
    {
        $categories = FoodTruck::findOrFail($id)->categories;
        return response()->json($categories);
    }

    public function getSubCategories($id)
    {
        $subCategories = FoodTruck::findOrFail($id)->subCategories;
        return response()->json($subCategories);
    }

    public function getMenuItems($id)
    {
        $menuItems = FoodTruck::findOrFail($id)->menuItems;
        return response()->json($menuItems);
    }

    public function uploadImages(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:' . (1024 * 10),
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $foodTruck = FoodTruck::findOrFail($id);
        $uploadedImages = [];

        try {
            DB::beginTransaction();

            foreach ($request->file('images') as $image) {
                $path = $image->store('food-trucks/' . $foodTruck->id, 'public');

                $uploadedImages[] = FoodTruckImage::create([
                    'food_truck_id' => $foodTruck->id,
                    'image_path' => $path,
                ]);
            }

            DB::commit();
            return response()->json($uploadedImages, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            // Delete any uploaded files if transaction fails
            foreach ($uploadedImages as $image) {
                Storage::disk('public')->delete($image->image_path);
            }
            return response()->json(['message' => 'Failed to upload images: ' . $e->getMessage()], 500);
        }
    }

    public function deleteImage(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'image_path' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $foodTruck = FoodTruck::findOrFail($id);
        $image = $foodTruck->images()->where('image_path', $request->image_path)->firstOrFail();

        try {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();

            return response()->json(['message' => 'Image deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Failed to delete image: ' . $e->getMessage()], 500);
        }
    }
}
