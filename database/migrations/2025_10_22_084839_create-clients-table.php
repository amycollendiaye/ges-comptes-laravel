<?php

use App\Models\Client;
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
         schema::create('clients',function(Blueprint $table){
            $table->uuid('id')->primary();
            $table->string('nom');
            $table->string('prenom');
            $table->string('telephone')->unique();
            $table->string('adresse');
            $table->string('cni')->unique();
            $table->timestamps();    
            $table->index("telephone");
            $table->index("nom");
            $table->index("cni");
            $table->index("prenom");
            $table->index("adresse");

            

            

            

            


      







         });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
                Schema::dropIfExists('clients');

    }
};
