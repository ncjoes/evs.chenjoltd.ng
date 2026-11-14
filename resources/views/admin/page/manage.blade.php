@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h3>
            Website Pages
            <a class="btn btn-primary pull-right" href="{{route('admin.page.create')}}">New Website Page...</a>
        </h3>
    </div>
    <hr/>

    <form class="ajax-form" method="post" action="{{route('admin.page.manage')}}">
        {{csrf_field()}}
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="basic-datatable">
                        <thead>
                        <tr>
                            <th width="2%">##</th>
                            <th>Title</th>
                            <th width="10%">Last Modified</th>
                            <th width="10%">&hellip;</th>
                            <th width="2%"><i class="fa fa-check-square"></i></th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($all_pages as $page)
                            <tr class="@if($page->trashed()) danger @endif">
                                <td>{{$loop->index+1}}</td>
                                <td><label for="i-{{$page->id}}">{{$page->title}}</label></td>
                                <td>{{date_time_for_humans($page->updated_at)}}</td>
                                <td class="center"><a href="{{$page->edit_url}}"><i class="fa fa-edit"></i> Edit</a></td>
                                <td class="center"><input type="checkbox" name="ids[]" value="{{$page->id}}" id="i-{{$page->id}}"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    <strong>No pages yet.</strong>
                                    <p><a href="{{route('admin.page.create')}}" class="btn btn-primary">Create Page</a></p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="5">
                                <div class="pull-right">
                                    <label for="action">With Selected?</label>
                                    <select class="form-control d-inline btn btn-sm" style="width: auto;" id="action" name="action">
                                        <option value="delete">Delete</option>
                                        <option value="restore">Restore</option>
                                        <option value="delete_permanently">Delete Permanently</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Go</button>
                                </div>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="text-center">{{$all_pages->links()}}</div>
            </div>
        </div>
    </form>
@endsection
