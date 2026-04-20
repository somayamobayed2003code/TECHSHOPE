<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    use HasFactory;
    public static function checkSite()
    {
        $site = Self::all();
        if (count($site) == 0) {
            $newSite = new Site();
            $newSite->site_name = 'متجر لبيع الألكترونيات';
            $newSite->site_address = 'حلب الجميلية';
            $newSite->site_desc = 'يوجد لدينا جميع أنواع اللابتوبات ومستلزماتها';
            $newSite->site_phone = '0912345678';
            $newSite->save();
        }
        // return Self::first();
    }
}
