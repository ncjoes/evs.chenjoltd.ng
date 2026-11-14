@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h3>
            Manage Blog Posts
            <a class="btn btn-primary pull-right" href="{{route('admin.post.create')}}">New Blog Post...</a>
        </h3>
    </div>
    <hr/>

    <form class="ajax-form" method="post" action="{{route('admin.post.manage')}}">
        {{csrf_field()}}
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="basic-datatable">
                        <thead>
                        <tr>
                            <th width="2%">##</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Tags</th>
                            <th width="10%">Date Published</th>
                            <th width="10%">Last Modified</th>
                            <th width="4%">&hellip;</th>
                            <th width="2%"><i class="fa fa-check-square"></i></th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $sn = endSN($all_posts) @endphp
                        @forelse($all_posts as $post)
                            <tr class="@if($post->trashed()) bg-danger @endif">
                                <td>{{$sn--}}</td>
                                <td><label for="i-{{$post->id}}">{{$post->title}}</label></td>
                                <td>{{$post->category}}</td>
                                <td>{{$post->getTagsStr()}}</td>
                                <td>{{date_time_for_humans($post->published_at)}}</td>
                                <td>{{date_time_for_humans($post->updated_at)}}</td>
                                <td class="center"><a href="{{$post->edit_url}}"><i class="fa fa-edit"></i> Edit</a></td>
                                <td class="center"><input type="checkbox" name="ids[]" value="{{$post->id}}" id="i-{{$post->id}}"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    <strong>No blog posts yet.</strong>
                                    <p><a href="{{route('admin.post.create')}}" class="btn btn-primary">Create Post</a></p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="8">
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
                <div class="text-center">{{$all_posts->links()}}</div>
            </div>
        </div>
    </form>
@endsection
