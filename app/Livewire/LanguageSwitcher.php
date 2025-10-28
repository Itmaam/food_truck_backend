<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageSwitcher extends Component
{
    public $currentLanguage;
    public $languages = [
        'en' => 'English',
        'ar' => 'العربية',
    ];

    public function mount()
    {
        $this->currentLanguage = App::currentLocale();
    }

    public function changeLanguage($lang)
    {
        App::setLocale($lang);
        Session::put('locale', $lang);
        $this->currentLanguage = $lang;
        $this->redirect(request()->header('Referer'));
    }

    public function render()
    {
        return view('livewire.language-switcher');
    }
}
