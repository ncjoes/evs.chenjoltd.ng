@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h3>
            FAQs <small>(Frequently Asked Questions)</small>
            <a class="btn btn-primary pull-right" href="{{route('admin.faq.create')}}">New FAQ...</a>
        </h3>
    </div>
    <hr/>

    <form class="ajax-form" method="post" action="{{route('admin.faq.manage')}}">
        {{csrf_field()}}
        <div class="panel panel-default">
            <div class="panel-body">
                <div class="table-responsive">
                    <table cellpadding="0" cellspacing="0" border="0"
                           class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th width="2%">SN</th>
                            <th width="15%">Group</th>
                            <th>Question/Answer</th>
                            <th>Status</th>
                            <th width="5%">&hellip;</th>
                            <th width="2%"><i class="fa fa-check-square"></i></th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($faqs as $faq)
                            <tr class="@if($faq->trashed()) danger @endif">
                                <td>{{$loop->index+1}}</td>
                                <td>{{$faq->group}}</td>
                                <td><label for="i-{{$faq->id}}">{{$faq->question}}</label>
                                    <p>{!! clamp($faq->answer,200) !!}</p></td>
                                <td>{{$faq->status()}}</td>
                                <td class="center no-wrap"><a href="{{$faq->edit_url}}"><i class="fa fa-edit"></i> Edit</a></td>
                                <td class="center"><input type="checkbox" name="ids[]" value="{{$faq->id}}" id="i-{{$faq->id}}"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    <strong>No faqs yet.</strong>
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
                <div class="text-center">{{$faqs->links()}}</div>
            </div>
        </div>
    </form>
@endsection
