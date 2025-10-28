<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\SubCategory;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [

            [
                'name' => 'Fast Food',
                'ar_lang' => 'الوجبات السريعة',
                'status' => 1,
                'sub' => [
                    [
                        'name' => 'Burgers',
                        'ar_lang' => 'برجر',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Fries',
                        'ar_lang' => 'بطاطس مقلية',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Hot Dogs',
                        'ar_lang' => 'هوت دوج',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Sandwiches',
                        'ar_lang' => 'ساندويتشات',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Nuggets',
                        'ar_lang' => 'ناجتس',
                        'status' => 1,

                    ],
                    [
                        'name' => 'Wraps',
                        'ar_lang' => 'لفائف',
                        'status' => 1,
                    ]
                ],
            ],
            [
                'name' => 'BBQ & Grill',
                'ar_lang' => 'الشواء والشوايات',
                'status' => 1,
                'sub' => [
                    [
                        'name' => 'Smoked Meats',
                        'ar_lang' => 'لحوم مدخنة',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Ribs',
                        'ar_lang' => 'ضلوع',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Brisket',
                        'ar_lang' => 'صدر لحم البقر',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Grilled Chicken',
                        'ar_lang' => 'دجاج مشوي',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Kebabs',
                        'ar_lang' => 'كباب',
                        'status' => 1,
                    ]
                ]
            ],
            [
                'name' => 'Asian',
                'ar_lang' => 'آسيوي',
                'status' => 1,
                'sub' => [
                    [
                        'name' => 'Chinese',
                        'ar_lang' => 'صيني',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Japanese',
                        'ar_lang' => 'ياباني',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Thai',
                        'ar_lang' => 'تايلاندي',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Korean',
                        'ar_lang' => 'كوري',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Vietnamese',
                        'ar_lang' => 'فيتنامي',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Mongolian',
                        'ar_lang' => 'منغولي',
                        'status' => 1,
                    ]
                ]
            ],
            [
                'name' => 'Indian',
                'ar_lang' => 'هندي',
                'status' => 1,
                'sub' => [
                    [
                        'name' => 'North Indian',
                        'ar_lang' => 'شمالي هندي',
                        'status' => 1,
                    ],
                    [
                        'name' => 'South Indian',
                        'ar_lang' => 'جنوبي هندي',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Biryani',
                        'ar_lang' => 'برياني',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Chaat',
                        'ar_lang' => 'تشات',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Tandoori',
                        'ar_lang' => 'تانوري',
                        'status' => 1,
                    ]
                ]
            ],
            [
                'name' => 'Middle Eastern',
                'ar_lang' => 'شرق أوسطي',
                'status' => 1,
                'sub' => [
                    [
                        'name' => 'Shawarma',
                        'ar_lang' => 'شاورما',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Falafel',
                        'ar_lang' => 'فلافل',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Kebabs',
                        'ar_lang' => 'كباب',
                        'status' => 1,
                    ],
                    [
                        'name' => "Hummus & Dips",
                        "ar_lang" => "حمص ومقبلات",
                        "status" => 1
                    ]
                ]
            ],
            [
                'name' => 'Italian',
                'ar_lang' => 'إيطالي',
                'status' => 1,
                'sub' => [
                    [
                        'name' => 'Pizza',
                        'ar_lang' => 'بيتزا',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Pasta',
                        'ar_lang' => 'باستا',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Lasagna',
                        'ar_lang' => 'لازانيا',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Risotto',
                        'ar_lang' => 'ريزوتو',
                        'status' => 1,
                    ]
                ]
            ],
            [
                'name' => 'Mexican',
                'ar_lang' => 'مكسيكي',
                'status' => 1,
                'sub' => [
                    [
                        'name' => 'Tacos',
                        'ar_lang' => 'تاكو',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Burritos',
                        'ar_lang' => 'بوريطو',
                        'status' => 1,
                    ],
                    [
                        'name' => "Quesadillas",
                        "ar_lang" => "كيساديلا",
                        "status" => 1
                    ],
                    [
                        "name" => "Nachos",
                        "ar_lang" => "ناتشوز",
                        "status" => 1
                    ],
                    [
                        "name" => "Enchiladas",
                        "ar_lang" => "إنشيلادا",
                        "status" => 1
                    ]
                ]
            ],
            [
                'name' => "African",
                "ar_lang" => "أفريقي",
                "status" => 1,
                "sub" => [
                    [
                        "name" => "Nigerian",
                        "ar_lang" => "نيجيري",
                        "status" => 1
                    ],
                    [
                        "name" => "Ethiopian",
                        "ar_lang" => "إثيوبي",
                        "status" => 1
                    ],
                    [
                        "name" => "South African",
                        "ar_lang" => "جنوب أفريقي",
                        "status" => 1
                    ],
                    [
                        "name" => "Moroccan",
                        "ar_lang" => "مغربي",
                        "status" => 1
                    ]
                ]
            ],
            [
                'name' => 'Seafood',
                'ar_lang' => 'مأكولات بحرية',
                'status' => 1,
                'sub' => [
                    [
                        'name' => 'Fish Fry',
                        'ar_lang' => 'سمك مقلي',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Shrimp',
                        'ar_lang' => 'جمبري',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Lobster',
                        'ar_lang' => 'لوبستر',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Crab',
                        'ar_lang' => 'سرطان البحر',
                        'status' => 1,
                    ],
                    [
                        "name" => "Sushi",
                        "ar_lang" => "سوشي",
                        "status" => 1
                    ]
                ]
            ],
            [
                'name' => "Vegan & Vegetarian",
                "ar_lang" => "نباتي ونباتي",
                "status" => 1,
                "sub" => [
                    [
                        "name" => "Plant-Based Bowls",
                        "ar_lang" => "أطباق نباتية",
                        "status" => 1
                    ],
                    [
                        "name" => "Vegan Burgers",
                        "ar_lang" => "برجر نباتي",
                        "status" => 1
                    ],
                    [
                        "name" => "Salads",
                        "ar_lang" => "سلطات",
                        "status" => 1
                    ],
                    [
                        "name" => "Smoothies",
                        "ar_lang" => "سموذي",
                        "status" => 1
                    ]
                ]
            ],
            [
                'name' => "Desserts",
                "ar_lang" => "حلويات",
                "status" => 1,
                "sub" => [
                    [
                        "name" => "Ice Cream",
                        "ar_lang" => "آيس كريم",
                        "status" => 1
                    ],
                    [
                        "name" => "Cakes",
                        "ar_lang" => "كعك",
                        "status" => 1
                    ],
                    [
                        "name" => "Cookies",
                        "ar_lang" => "كو
كيز",
                        'status' => 1,
                    ],
                    [
                        "name" => "Pastries",
                        "ar_lang" => "معجنات",
                        "status" => 1
                    ],
                    [
                        "name" => "Donuts",
                        "ar_lang" => "دوناتس",
                        "status" => 1
                    ]
                ]
            ],
            [
                'name' => "Breakfast & Brunch",
                "ar_lang" => "إفطار وغداء",
                "status" => 1,
                "sub" => [
                    [
                        "name" => "Pancakes",
                        "ar_lang" => "بان كيك",
                        "status" => 1
                    ],
                    [
                        "name" => "Waffles",
                        "ar_lang" => "وافلز",
                        "status" => 1
                    ],
                    [
                        "name" => "Omelettes",
                        "ar_lang" => "أومليت",
                        "status" => 1
                    ],
                    [
                        "name" => "Bagels",
                        "ar_lang" => "بيغلز",
                        "status" => 1
                    ],
                    [
                        'name' => 'Avocado Toast',
                        'ar_lang' => 'توست الأفوكادو',
                        'status' => 1,
                    ]
                ]
            ],
            [
                'name' => 'Street Food',
                'ar_lang' => 'طعام الشارع',
                'status' => 1,
                'sub' => [
                    [
                        'name' => 'Churros',
                        'ar_lang' => 'تشوروس',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Corn Dogs',
                        'ar_lang' => 'كورندوج',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Tornados',
                        'ar_lang' => 'تورنادوس',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Pakoras',
                        'ar_lang' => 'باكورا',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Samosas',
                        'ar_lang' => 'سمبوسة',
                        'status' => 1,
                    ]
                ]
            ],
            [
                'name' => "Fusion",
                "ar_lang" => "مزيج",
                "status" => 1,
                "sub" => [
                    [
                        "name" => "Tex-Mex",
                        "ar_lang" => "تيكس مكس",
                        "status" => 1
                    ],
                    [
                        "name" => "Asian Fusion",
                        "ar_lang" => "مزيج آسيوي",
                        "status" => 1
                    ],
                    [
                        "name" => "Mediterranean Fusion",
                        "ar_lang" => "مزيج متوسطي",
                        "status" => 1
                    ],
                    [
                        "name" => "Italian Fusion",
                        "ar_lang" => "مزيج إيطالي",
                        "status" => 1
                    ]
                ]
            ],
            [
                'name' => 'Beverages',
                'ar_lang' => 'مشروبات',
                'status' => 1,
                'sub' => [
                    [
                        'name' => 'Coffee',
                        'ar_lang' => 'قهوة',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Tea',
                        'ar_lang' => 'شاي',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Juices',
                        'ar_lang' => 'عصائر',
                        'status' => 1,
                    ],
                    [
                        'name' => 'Smoothies',
                        'ar_lang' => 'سموذي',
                        'status' => 1,
                    ],
                    [
                        "name" => "Soft Drinks",
                        "ar_lang" => "مشروبات غازية",
                        "status" => 1
                    ]
                ]
            ]
        ];

        foreach ($categories as $categoryData) {
            $category = Category::create([
                'name' => $categoryData['name'],
                'ar_lang' => $categoryData['ar_lang'],
                'status' => $categoryData['status'],
            ]);

            foreach ($categoryData['sub'] as $subCategoryData) {
                SubCategory::create([
                    'category_id' => $category->id,
                    'name' => $subCategoryData['name'],
                    'ar_lang' => $subCategoryData['ar_lang'],
                    'status' => $subCategoryData['status'],
                ]);
            }
        }
    }
}
