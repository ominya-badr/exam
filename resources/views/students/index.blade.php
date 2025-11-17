@extends('layouts.app')
@section('content')
    <a href="{{route('students.create')}}" class="btn btn-primary mb-2">Add Student</a>
    @if(session('success'))
        <div class="alert alert-success">{{session('success')}}</div>
    @endif
    <table class="table">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Phone</th>
                <th scope="col">Image</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
            <tr>
                <td>{{$student->id}}</th>
                <td>{{$student->name}}</td>
                <td>{{$student->email}}</td>
                <td>{{$student->phone}}</td>
                <td>
                    @if ($student->image)
                        <img src="{{asset('storage/'.$student->image)}}" alt="" width="80">
                    @endif
                </td>
                <td>
                    <a href="{{route('students.edit',$student->id)}}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{route('students.destroy',$student->id)}}" method="POST" style="display: inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
                
            @endforeach
        </tbody>
    </table>
@endsection
