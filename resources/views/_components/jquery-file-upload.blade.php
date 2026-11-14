<div class="panel panel-default">
    <div class="panel-body">
        <form id="fileupload" action="{{$uploadUrl}}" method="POST" enctype="multipart/form-data">
            {{csrf_field()}}
            <div class="panel panel-default">

                <div class="panel-body">

                    <!-- Redirect browsers with JavaScript disabled to the origin page -->
                    <noscript><input type="hidden" name="redirect" value="https://blueimp.github.io/jQuery-File-Upload/"></noscript>

                    <!-- The table listing the files available for upload/download -->
                    <table role="presentation" class="table table-striped">
                        <thead>
                        <tr>
                            <th width="10%">Thumb</th>
                            <th width="50%">Name</th>
                            <th>Size</th>
                            <th>Progress</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody class="files">
                        @foreach($files as $file)
                            <tr class="template-download">
                                <td>
                                    <span class="preview">
                                        <a href="{{$file->getFullUrl()}}" title="{{$file->name}}" download="{{$file->name}}" data-gallery>
                                            @if($file->isImg())
                                                <img src="{{ $file->getFullUrl() }}">
                                            @endif
                                        </a>
                                    </span>
                                </td>
                                <td>
                                    <p class="name">
                                        <a href="{{$file->getFullUrl()}}" title="{{$file->name}}" download="{{$file->name}}" data-gallery>{{$file->name}}</a>
                                    </p>
                                </td>
                                <td>
                                    <span class="size">{{$file->human_readable_size}}</span>
                                </td>
                                <td>
                                    <div class="progress progress-xs">
                                        <div style="width: 100%" aria-valuemax="100" aria-valuemin="0"
                                             aria-valuenow="40" role="progressbar"
                                             class="progress-bar progress-bar-success">
                                            <span class="sr-only">100% Complete (success)</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="status">ok</span>
                                </td>
                                <td>
                                    @if ($file->delete_url)
                                        <button class="btn btn-danger delete btn-sm" data-type="DELETE" data-url="{{$file->delete_url}}" data-xhr-fields='{"withCredentials":true}'>
                                            <i class="glyphicon glyphicon-trash"></i>
                                            <span>Delete</span>
                                        </button>
                                        <input type="checkbox" name="delete" value="1" class="toggle mx-2">
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="5">{{$files->links()}}</td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-6">
                    <div class="fileupload-progress">
                        <div class="progress">
                            <div class="progress-bar progress-bar-info progress-bar-striped" role="progressbar"
                                 aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 00%">
                                <span class="sr-only">20% Complete</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <!-- The fileupload-buttonbar contains buttons to add/delete files and start/cancel the upload -->
                    <div class="fileupload-buttonbar btn-group pull-right">
                        <!-- The fileinput-button span is used to style the file input field as button -->
                        <span class="btn btn-sm btn-success fileinput-button">
                        <i class="glyphicon glyphicon-plus"></i>&nbsp;
                        <span>Add_Images...</span>
                        <input accept="{{$accept_formats}}" type="file" name="files[]" multiple>
                    </span>
                        <button type="submit" class="btn btn-sm btn-primary start">
                            <i class="glyphicon glyphicon-upload"></i>&nbsp;
                            <span>Start</span>
                        </button>
                        <button type="reset" class="btn btn-sm btn-warning cancel">
                            <i class="glyphicon glyphicon-ban-circle"></i>&nbsp;
                            <span>Cancel</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger delete">
                            <i class="glyphicon glyphicon-trash"></i>&nbsp;
                            <span>Delete</span>
                        </button>
                        <label class="btn btn-sm btn-default">
                            <input type="checkbox" class="toggle btn btn-sm">
                            Select All
                            <!-- The global file processing state -->
                            <span class="fileupload-process"></span>
                        </label>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- The blueimp Gallery widget -->
<div id="blueimp-gallery" class="blueimp-gallery blueimp-gallery-controls" data-filter=":even">
    <div class="slides"></div>
    <h3 class="title"></h3>
    <a class="prev">‹</a>
    <a class="next">›</a>
    <a class="close">×</a>
    <a class="play-pause"></a>
    <ol class="indicator"></ol>
</div>

<!-- The template to display files available for upload -->
<script id="template-upload" type="text/x-tmpl">
    {% for (var i=0, file; file=o.files[i]; i++) { %}
        <tr class="template-upload fade">
            <td>
                <span class="preview"></span>
            </td>
            <td>
                <p class="name">{%=file.name%}</p>
                <strong class="error text-danger"></strong>
            </td>
			<td>
                <p class="size">size...</p>
            </td>
			<td>


				<div class="progress progress-xs">
				  <div style="width: 0%" aria-valuemax="100" aria-valuemin="0" aria-valuenow="40" role="progressbar" class="progress-bar progress-bar-success"></div>
				</div>
            </td>

			<td>
                <p class="Status">Status</p>
            </td>

            <td>
                {% if (!i && !o.options.autoUpload) { %}
                    <button class="btn btn-primary btn-sm start" disabled>
                        <i class="glyphicon glyphicon-upload"></i>&nbsp;<span>Start</span>
                    </button>
                {% } %}
                {% if (!i) { %}
                    <button class="btn btn-warning btn-sm cancel">
                        <i class="glyphicon glyphicon-ban-circle"></i>&nbsp;<span>Cancel</span>
                    </button>
                {% } %}
            </td>
        </tr>
    {% } %}





</script>

<!-- The template to display files available for download -->
<script id="template-download" type="text/x-tmpl">
    {% for (var i=0, file; file=o.files[i]; i++) { %}
        <tr class="template-download fade">
            <td>
                <span class="preview">
                    {% if (file.thumbnailUrl) { %}
                        <a href="{%=file.url%}" title="{%=file.name%}" download="{%=file.name%}" data-gallery><img src="{%=file.thumbnailUrl%}"></a>
                    {% } %}
                </span>
            </td>
            <td>
                <p class="name">
                    {% if (file.url) { %}
                        <a href="{%=file.url%}" title="{%=file.name%}" download="{%=file.name%}" {%=file.thumbnailUrl?'data-gallery':''%}>{%=file.name%}</a>
                    {% } else { %}
                        <span>{%=file.name%}</span>
                    {% } %}
                </p>
                {% if (file.error) { %}
                    <div><span class="label label-danger">Error</span> {%=file.error%}</div>
                {% } %}
            </td>
            <td>
                <span class="size">{%=o.formatFileSize(file.size)%}</span>
            </td>
			<td>
                <div class="progress progress-xs">
				  <div style="width: 100%" aria-valuemax="100" aria-valuemin="0" aria-valuenow="40" role="progressbar" class="progress-bar progress-bar-success">
					<span class="sr-only">100% Complete (success)</span>
				  </div>
				</div>
            </td>
			<td>
                <span class="status">ok</span>
            </td>
            <td>
                {% if (file.deleteUrl) { %}
                    <button class="btn btn-danger delete btn-sm" data-type="{%=file.deleteType%}" data-url="{%=file.deleteUrl%}"{% if (file.deleteWithCredentials) { %} data-xhr-fields='{"withCredentials":true}'{% } %}>
                        <i class="glyphicon glyphicon-trash"></i>
                        <span>Delete</span>
                    </button>
                    <input type="checkbox" name="delete" value="1" class="toggle mx-2">
                {% } else { %}
                    <button class="btn btn-warning btn-sm cancel">
                        <i class="glyphicon glyphicon-ban-circle"></i>
                        <span>Cancel</span>
                    </button>
                {% } %}
            </td>
        </tr>
    {% } %}


</script>
