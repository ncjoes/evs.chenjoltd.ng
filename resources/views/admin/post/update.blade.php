@extends('layouts.admin')

@section('scripts')
    <script type="text/javascript" src="{{asset('js/admin-basic-forms.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/admin-wysihtml.js')}}"></script>
    <script type="text/javascript" src="{{asset('js/admin-img_cropper.js')}}"></script>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-6 col-lg-offset-3">
            <div class="panel panel-default">
                <div class="panel-heading clearfix">
                    Update Blog Post
                    <a href="{{route('admin.post.manage')}}" class="btn btn-sm btn-default pull-right">All Posts</a>
                </div>
                <div class="panel-body">

                    <form class="form-horizontal ajax-form" method="POST" action="{{$post->edit_url}}">

                        <div class="row form-group">
                            <div class="col-sm-12">
                                <div class="pic-container text-center">
                                    <div class="padd-lg">
                                        <img class="img-responsive center-block cropper-destination cover_photo" itemprop="image" src="{{$post->cover_url}}"
                                             alt="{{$post->cover_url}}" style=""/>
                                    </div>
                                    <div class="after text-center" style="padding-top: 2em;">
                                        <label class="btn btn-primary" for="cover_photo">
                                            <span class="fa fa-camera"></span>
                                            <strong>
                                                @if(empty($post->cover_photo))
                                                    Upload Cover Image
                                                @else
                                                    Change Cover Image
                                                @endif
                                            </strong>
                                        </label>
                                        <input class="hidden cropper-source" id="cover_photo" type="file" data-handler="{{route('admin.post.image', ['post' => $post])}}"
                                               data-width="920" data-height="540" data-attribute="cover_photo" data-preview="{{$post->cover_url}}" data-viewmode="0"
                                               accept=".png,.jpg,.jpeg"/>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="category" class="col-md-2 control-label">Category</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="category" name="category" required value="{{$post->category}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="title" class="col-md-2 control-label">Title</label>
                            <div class="col-md-10">
                                <input type="text" class="form-control" id="title" name="title" required placeholder="A short name for your page" value="{{$post->title}}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="summary" class="col-md-2 control-label">Summary</label>
                            <div class="col-md-10">
                                <textarea id="summary" name="summary" class="form-control" rows="5">{{$post->summary}}</textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="content" class="col-md-2 control-label">Content</label>
                            <div class="col-md-10">
                                <textarea id="content" name="content" required class="form-control wysihtml" rows="40">{!! $post->content !!}</textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="tags" class="col-md-2 control-label">Tags</label>
                            <div class="col-md-10">
                                <textarea id="tags" name="tags" class="form-control" rows="5">{{$post->getTagsStr("\n")}}</textarea>
                                <p class="text-muted small">Separate multiple entries with line-break.</p>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="col-sm-4 col-sm-offset-2">
                                <label class="cr-styled">
                                    <input type="checkbox" name="published" value="1" @if($post->is_published) checked @endif>
                                    <i class="fa"></i> Published?
                                </label>
                            </div>

                            <label for="published_at" class="col-md-2 control-label">Date Published</label>
                            <div class="col-md-4">
                                <input type="date" class="form-control" id="published_at" name="published_at"
                                       value="{{is_object($post->published_at) ? $post->published_at->format('Y-m-d') : ''}}">
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="col-md-offset-2 col-md-10">
                                <button type="submit" class="btn btn-primary">Save Changes to this Post <i class="fa fa-save"></i></button>
                                <a href="{{$post->url}}" target="_blank" class="btn btn-sm btn-secondary">View as Guest</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('_components.image-previewer')
@endsection
