<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create("comptes",function(Blueprint $table){
                $table->uuid('id')->primary();
                $table->uuid('client_id');

            $table->foreign('client_id')
             ->references('id')
             ->on('clients')
             ->onDelete('cascade');
                $table->string('statut');
                $table->string('solde');
                $table->string("devise");
                $table->string('numcompte')->unique();
                $table->string('type');

                $table->index(['statut','solde','numcompte','type','client_id','devise']);





         });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
