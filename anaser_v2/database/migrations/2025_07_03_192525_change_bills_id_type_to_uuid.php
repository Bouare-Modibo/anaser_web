<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bills', function (Blueprint $table) {
            // Drop the auto-incrementing primary key
            $table->dropPrimary();

            // Change 'id' column to string
            $table->uuid('id')->change();
            // $table->char('id', 36)->change();
            // Re-add the primary key constraint
            $table->primary('id');

            // Étape 4 : Ajouter la colonne tracking_number auto-incrémentée
            $table->unsignedBigInteger('tn')->nullable()->after('id');
        });

        // Étape 5 : Copier les anciennes valeurs numériques de 'id' dans la colonne 'tn'
        // Par exemple, si id = "5", tn = 5
        DB::table('bills')
            ->whereRaw('id REGEXP "^[0-9]+$"')
            ->update([
                'tn' => DB::raw('CAST(id AS UNSIGNED)')
            ]);

        // Étape 6 : Modifier la colonne 'tn' pour qu’elle devienne AUTO_INCREMENT + UNIQUE
        // Cela permet à toutes les nouvelles entrées de recevoir un numéro de suivi automatiquement
        DB::statement('ALTER TABLE bills MODIFY tn BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, ADD UNIQUE KEY tn_unique (tn)');


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bills', function (Blueprint $table) {
            //
        });
    }
};
