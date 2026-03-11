
  <!DOCTYPE html>
<html>
    <style>
   
  
    input[type="text"], 
    input[type="password"], 
    input[type="email"], 
    select {
        padding: 5px; 
        font-size: 16px; 
        border: 2px solid #000; 
       
        margin-bottom: 2px; 
        border-radius: 5px; 
    }
</style>
<head>
    <title>Registration Form</title>
</head>
<body >

           
        </tr>
<form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <table align="center" width="1000" cellpadding="15">

         <tr>
            <td colspan="2" align="center">
                <h1> Registration Form</h1>
            </td>

        <tr>
            <td>Full Name:</td>
            <td >
               <input type="text" name="full_name" size="85" value="{{ old('full_name') }}">
                    @error('full_name') <span class="text-danger">{{ $message }}</span> @enderror
            </td>
        </tr>

        <tr>
            <td>Email :</td>
            <td>
                <input type="email" name="email" size="85" value="{{ old('email') }}" required>
                @error('email')<div style="color:red;">{{ $message }}</div>@enderror
            </td>
        </tr>
        <tr>
            <td> Official_Email :</td>
            <td>
                <input type="email" name="official_email" size="85" value="{{ old('official_email') }}" required>
                @error('official_email')<div style="color:red;">{{ $message }}</div>@enderror
            </td>
        </tr>

        <tr>
            <td>Mobile no. :</td>
            <td>
                <input type="text" name="country_code" size="1" value="+44" required> -
                <input type="text" name="mobile_no" size="75" value="{{ old('mobile_no') }}" required>
                @error('mobile_no')<div style="color:red;">{{ $message }}</div>@enderror
            </td>
        </tr>
              <tr>
            <td>Department :</td>
            <td>
                <select name="department" required>
                    <option value="">- Select Department -</option>
                    <option value="CSE" {{ old('department')=='CSE' ? 'selected' : '' }}>CSE</option>
                    <option value="EEE" {{ old('department')=='EEE' ? 'selected' : '' }}>EEE</option>
                    <option value="CIVIL" {{ old('department')=='CIVIL' ? 'selected' : '' }}>CIVIL</option>
                    <option value="MECH" {{ old('department')=='MECH' ? 'selected' : '' }}>MECH</option>
                    <option value="BBA" {{ old('department')=='BBA' ? 'selected' : '' }}>BBA</option>
                </select>
                @error('department')<div style="color:red;">{{ $message }}</div>@enderror
            </td>
        </tr>
         <tr>
            <td>Company Name:</td>
            <td>
                <input type="text" name="company_name" size="85" value="{{ old('company_name') }}" required>
                @error('company_name')
                    <div style="color:red;">{{ $message }}</div>
                @enderror
            </td>
        </tr>
    
         <tr>
            <td> Extension Number :</td>
            <td>
                <input type="text" name="extension_number" size="85" value="{{ old('extension_number') }}">
                   @error('extension_number') <span class="text-danger">{{ $message }}</span> @enderror
            </td>
        </tr>   
         <tr>
            <td>Voip User Name:</td>
            <td>
                <input type="text" name="voip_user_name" size="85" value="{{ old('voip_user_name') }}" required>
                @error('voip_user_name')
                    <div style="color:red;">{{ $message }}</div>
                @enderror
            </td>
        </tr>
        <tr>
            <td>Password :</td>
            <td>
                <input type="password" name="password" size="85" required>
                @error('password')<div style="color:red;">{{ $message }}</div>@enderror
            </td>
        </tr>

         <tr>
            <td>Responsible Person:</td>
            <td>
                <input type="text" name="responsible_person" size="85" value="{{ old('responsible_person') }}" required>
                @error('responsible_person')
                    <div style="color:red;">{{ $message }}</div>
                @enderror
            </td>
        </tr>
         <tr>
            <td colspan="5" align="center" >
                <input type="submit" value="Submit" style="padding: 10px 30px; font-size: 20px; font-weight: bold;  cursor: pointer;">
            </td>
        </tr>

    </table>


    @if(session('success'))
    <div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 10px; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
@endif

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
</form>

</body>
</html>
