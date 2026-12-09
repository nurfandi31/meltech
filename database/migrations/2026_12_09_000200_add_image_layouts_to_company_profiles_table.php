<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->string('logo_position', 20)->default('center')->after('logo');
            $table->string('logo_fit', 10)->default('contain')->after('logo_position');
            $table->string('hero_position', 20)->default('center')->after('hero_image');
            $table->string('hero_fit', 10)->default('cover')->after('hero_position');
            $table->string('about_position', 20)->default('center')->after('about_image');
            $table->string('about_fit', 10)->default('cover')->after('about_position');
            $table->string('org_position', 20)->default('center')->after('org_image');
            $table->string('org_fit', 10)->default('contain')->after('org_position');
        });
    }

    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'logo_position', 'logo_fit',
                'hero_position', 'hero_fit',
                'about_position', 'about_fit',
                'org_position', 'org_fit',
            ]);
        });
    }
};
