<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use Illuminate\Http\Request;use Illuminate\Validation\Rule;
class ProfileController extends Controller { public function edit(Request $r){return view('admin.profile',['user'=>$r->user()]);} public function update(Request $r){$user=$r->user();$data=$r->validate(['name'=>['required','string','max:150'],'email'=>['required','email',Rule::unique('users')->ignore($user)],'current_password'=>['nullable','required_with:password','current_password'],'password'=>['nullable','string','min:8','confirmed']]);unset($data['current_password'],$data['password_confirmation']);if(empty($data['password']))unset($data['password']);$user->update($data);return back()->with('success','Compte administrateur mis à jour.');} }
