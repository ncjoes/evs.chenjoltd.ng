@extends('layouts.admin')

@section('scripts')
    <script type="text/javascript" src="{{asset('js/admin-basic-forms.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/admin-wysihtml.js')}}"></script>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-6 col-lg-offset-3">
            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    Create Post
                    <a href="{{route('admin.post.manage')}}" class="btn btn-sm btn-default pull-right">All Posts</a>
                </div>
                <div class="panel-body">

                    <form class="form-horizontal ajax-form" method="POST" action="{{route('admin.post.create')}}">
                        <div class="form-group">
                            <label for="category" class="col-md-2 control-label">Category</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="category" name="category" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="title" class="col-md-2 control-label">Title</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="title" name="title" required placeholder="A short name for your post">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="summary" class="col-md-2 control-label">Summary</label>
                            <div class="col-md-10">
                                <textarea id="summary" name="summary" class="form-control" rows="5"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="content" class="col-md-2 control-label">Content</label>
                            <div class="col-md-10">
                                <textarea id="content" name="content" class="form-control wysihtml" rows="40"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="tags" class="col-md-2 control-label">Tags</label>
                            <div class="col-md-10">
                                <textarea id="tags" name="tags" class="form-control" rows="5"></textarea>
                                <p class="text-muted small">Separate multiple entries with line-break.</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-md-10 col-md-offset-2">
                                <button type="submit" class="btn btn-primary">Create Blog Post <i class="fa fa-plus-square"></i></button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
