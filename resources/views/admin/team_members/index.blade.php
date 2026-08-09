@extends('master.master')

@section('content')
    <div class="page-content">
        <nav class="page-breadcrumb d-flex justify-content-between align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Team Members</a></li>
                <li class="breadcrumb-item active" aria-current="page">All Members</li>
            </ol>
            <a href="{{ route('admin.team_members.create') }}" class="btn btn-primary">Add Member</a>
        </nav>

        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Team Members</h6>
                        <div class="table-responsive">
                            <table id="dataTableExample" class="table">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Name</th>
                                        <th>Designation</th>
                                        <th>Image</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($members as $member)
                                        <tr>
                                            <td>{{ $member->sort_order }}</td>
                                            <td>{{ $member->name }}</td>
                                            <td>{{ Str::limit($member->designation, 40) }}</td>
                                            <td>
                                                @if ($member->image)
                                                    <img src="{{ asset($member->image) }}" alt="{{ $member->name }}" style="height: 45px; width: 45px; object-fit: cover; border-radius: 50%;">
                                                @else
                                                    {{ $member->initials ?: '-' }}
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge px-3 {{ $member->status ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $member->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.team_members.edit', $member) }}" class="btn btn-primary btn-icon" title="Edit">
                                                    <i data-feather="edit"></i>
                                                </a>
                                                <form id="delete_member_{{ $member->id }}" action="{{ route('admin.team_members.destroy', $member) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger btn-icon" onclick="if(confirm('Are you sure?')) document.getElementById('delete_member_{{ $member->id }}').submit();" title="Delete">
                                                        <i data-feather="trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
