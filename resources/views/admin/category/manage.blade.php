@extends('layouts.admin')

@section('content')
    <div class="page-header">
        <h3>
            Manage Product Categories
            <a class="btn btn-primary pull-right" href="{{route('admin.category.create')}}">New...</a>
        </h3>
    </div>
    <hr/>

    <div class="panel panel-default">
        <div class="panel-body">
            <form class="ajax-form" method="post" action="{{route('admin.category.manage')}}">
                {{csrf_field()}}
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                        <tr>
                            <th width="3rem">##</th>
                            <th width="5rem">Photo</th>
                            <th>Category Name</th>
                            <th>No. of Products</th>
                            <th>Billing Measure (for Shipping)</th>
                            <th>&hellip;</th>
                            <th width="3%"><i class="fa fa-check-square"></i></th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $sn = startSN($m_categories) @endphp
                        @forelse($m_categories as $category)
                            <tr>
                                <td>{{$sn++}}</td>
                                <td><img src="{{$category->photo_url}}" alt="..." style="max-width: 4rem;"></td>
                                <td><label for="i-{{$category->id}}">@if(is_object($category->parent)) {{$category->parent->name}} -> @endif {{$category->name}}</label></td>
                                <td class="no-wrap">{{$category->products()->count()}} products</td>
                                <td class="no-wrap">{{$category->getBillingMeasureLabel()}}</td>
                                <td class="center"><a href="{{$category->edit_url}}"><i class="fa fa-edit"></i> Details</a></td>
                                <td class="center"><input type="checkbox" name="ids[]" value="{{$category->id}}" id="i-{{$category->id}}"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center"><strong>No categories has been defined yet!</strong></td>
                            </tr>
                        @endforelse
                        </tbody>
                        <tfoot>
                        <tr>
                            <td colspan="7">
                                <div class="pull-right">
                                    <label for="action">With Selected?</label>
                                    <select class="form-control d-inline btn btn-sm" style="width: auto;" id="action" name="action">
                                        <option value="delete">Delete</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Go</button>
                                </div>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="my-5">{{$m_categories->links()}}</div>
            </form>
        </div>
    </div>
@endsection
