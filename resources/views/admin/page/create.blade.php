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
                    Create Page
                    <a href="{{route('admin.page.manage')}}" class="btn btn-sm btn-default pull-right">All Pages</a>
                </div>
                <div class="panel-body">

                    <form class="form-horizontal ajax-form" method="POST" action="{{route('admin.page.create')}}">

                        <div class="form-group">
                            <label for="title" class="col-md-2 control-label">Title</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="title" name="title" required
                                       placeholder="A short name for your page">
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
                                <textarea id="content" name="content" class="form-control wysihtml" rows="50"></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-3 col-sm-offset-2">
                                <label class="cr-styled">
                                    <input type="checkbox" name="published" value="1">
                                    <i class="fa"></i> Published?
                                </label>
                            </div>

                            <div class="col-sm-3">
                                <label class="cr-styled">
                                    <input type="checkbox" name="show_in_menu" value="1">
                                    <i class="fa"></i> Show in menu?
                                </label>
                            </div>

                            <div class="col-sm-3">
                                <label class="cr-styled">
                                    <input type="checkbox" name="show_in_footer" value="1">
                                    <i class="fa"></i> Show in footer?
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-10 col-md-offset-2">
                                <button type="submit" class="btn btn-primary">Create Web Page <i class="fa fa-plus-square"></i></button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
