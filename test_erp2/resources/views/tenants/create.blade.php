@extends('layouts.app')

@section('content')


<h1>Yeni Bayi</h1>

<form method="POST" action="/bayiler">
    @csrf

    <fieldset>
        <fieldset style="border:1px solid #ddd; padding:20px; margin-bottom:20px; background:#f9fafb;">
        <legend><strong>Bayi Bilgileri</strong></legend>

        <label>Bayi Adı</label><br>
        <input type="text" name="name"><br><br>

        <label>Kullanıcı Limiti</label><br>
        <input type="number" name="user_limit"><br><br>

        <label>Şirket Telefonu</label><br>
        <input type="text" name="company_phone"><br><br>

        <label>Yetkili Kişi</label><br>
        <input type="text" name="authorized_person"><br><br>
    </fieldset>

    <br>

    <fieldset>
        <fieldset style="border:1px solid #ddd; padding:20px; margin-bottom:20px; background:#f9fafb;">

        <legend><strong>Yönetici Bilgileri</strong></legend>

        <label>Admin Adı</label><br>
        <input type="text" name="admin_name"><br><br>

        <label>Admin Email (Giriş)</label><br>
        <input type="email" name="admin_email"><br><br>

        <label>Admin Şifre</label><br>
        <input type="password" name="admin_password"><br><br>
    </fieldset>

    <br>

    <button 
    type="submit"
    style="
        background:#2563eb;
        color:white;
        padding:10px 20px;
        border:none;
        border-radius:6px;
        font-size:15px;
        cursor:pointer;
    "
>
    Kaydet
</button>

</form>
@endsection

