<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Un bénéficiaire est choisi dans la liste du personnel. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beneficiaires', function (Blueprint $t) {
            $t->foreignId('personnel_id')->nullable()->unique()->after('id')
                ->constrained('personnels')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('beneficiaires', function (Blueprint $t) {
            $t->dropConstrainedForeignId('personnel_id');
        });
    }
};
