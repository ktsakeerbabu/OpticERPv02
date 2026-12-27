<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration{public function up():void{Schema::table('user_permissions',function(Blueprint $t){$t->boolean('can_view')->default(true)->after('permission_id');$t->boolean('can_approve')->default(false)->after('can_print');$t->boolean('can_post')->default(false)->after('can_approve');});}public function down():void{Schema::table('user_permissions',function(Blueprint $t){$t->dropColumn(['can_view','can_approve','can_post']);});}};
