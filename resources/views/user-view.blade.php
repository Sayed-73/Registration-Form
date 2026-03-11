  <!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
        
    </head>
    

    <body>

<div class="container-fluid mt-3">
    
    <div class="table-responsive">

        <form action="{{ url('/user/view') }}" method="GET">
            <div class="row m-2">
                <div class="col-md-10">
                    <input type="text" class="form-control" name="search"
                        placeholder="Search by Name ,Email or Department"
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </div>
        </form>

        <table class="table table-bordered table-striped w-100">
            <thead class="table-dark">
                <tr>
                    <th>full_name</th>
                    <th>email</th>
                    <th>official_email</th>
                    <th>mobile_no</th>
                    <th>department</th>
                    <th>company_name</th>
                    <th>extension_number</th>
                    <th>password</th>
                    <th>voip_user_name</th>
                    <th>responsible_person</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{$user->full_name}}</td>
                    <td>{{$user->email}}</td>
                    <td>{{$user->official_email}}</td>
                    <td>{{$user->mobile_no}}</td>
                    <td>{{$user->department}}</td>
                    <td>{{$user->company_name}}</td>
                    <td>{{$user->extension_number}}</td>
                    <td>{{$user->password}}</td>
                    <td>{{$user->voip_user_name}}</td>
                    <td>{{$user->responsible_person}}</td>

                   <td>

@if($user->status==1)

<a href="{{url('user/status/'.$user->id)}}">
<button class="btn btn-success btn-sm">
Active
</button>
</a>

@else

<a href="{{url('user/status/'.$user->id)}}">
<button class="btn btn-danger btn-sm">
Inactive
</button>
</a>

@endif

</td>

<td>

<a href="{{url('user/edit/'.$user->id)}}"
class="btn btn-primary btn-sm">
Edit
</a>

<a href="{{url('user/delete/'.$user->id)}}"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure?')">
Delete
</a>

</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $users->links() }}
        </div>

    </div>

</div>

</body>
</html>  
