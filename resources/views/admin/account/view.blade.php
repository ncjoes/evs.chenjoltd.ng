@extends('layouts.core.admin')

@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="panel panel-default">
                <div class="panel-body text-center">
                    <p class="px-5">
                        <img src="{{$_user->photo_url}}" class="img-responsive img-circle center-block"/>
                    </p>
                    <p class="h4">{{$_user->fullname}}</p>
                    <p>
                        <small>Registered on {{date_for_humans($_user->created_at)}}</small>
                    </p>
                    <p>
                        <small>
                            Referred by
                            {!! is_object($_user->referrer) ? '<a href="'.$_user->referrer->admin_url.'">'.$_user->referrer->name.'</a>' : 'nil' !!}
                        </small>
                    </p>
                    <p>
                        <small>Account UUID:</small>
                        <strong>{{$_user->uuid}}</strong>
                    </p>
                    <p>
                        <small>Username:</small>
                        <strong>{{$_user->username}}</strong>
                    </p>
                    <p>
                        <small>Email Address:</small>
                        <strong>{{$_user->email}}</strong>
                    </p>
                    <p>
                        <small>Account Status:</small>
                        <strong>{{$_user->status()}}</strong>
                    </p>
                    <div class="list-group">
                        <h6 class="list-group-item h6 font-bold small"><i class="fa fa-list-alt"></i> Quick links</h6>
                        <a class="list-group-item small"
                           href="{{route('core.admin.deposit.manage',['search'=>$_user->uuid])}}">
                            <i class="fa fa-cloud-upload"></i> Deposit History
                        </a>
                        <a class="list-group-item small"
                           href="{{route('core.admin.bonus.manage',['search'=>$_user->uuid])}}">
                            <i class="fa fa-trophy"></i> Bonus Earnings History
                        </a>
                        <a class="list-group-item small"
                           href="{{route('core.admin.withdrawal.manage',['search'=>$_user->uuid])}}">
                            <i class="fa fa-cloud-download"></i> Withdrawal History
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="panel panel-default">
                <div class="panel-body">

                    <ul role="tablist" class="nav nav-tabs" id="user-data-tabs">
                        <li class="active"><a data-toggle="tab" role="tab" href="#transactions">Account Summary</a></li>
                        <li><a data-toggle="tab" role="tab" href="#community">Community</a></li>
                        <li><a data-toggle="tab" role="tab" href="#advanced">Advanced</a></li>
                    </ul>

                    <div class="tab-content" id="user-data-panels">
                        <div id="transactions" class="tab-pane tabs-up fade panel panel-default active in">
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-sm-6 col-lg-3">
                                        <p class="text-center">
                                            <strong>Net-Deposits</strong><br/>
                                            <strong class="h1 money no-wrap" style="font-size: 3em;">
                                                {{$_user->getTotalDepositsStr()}}
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="col-sm-6 col-lg-3">
                                        <p class="text-center">
                                            <strong>Net-Withdrawals</strong><br/>
                                            <strong class="h1 money no-wrap" style="font-size: 3em;">
                                                {{$_user->getTotalWithdrawalsStr()}}
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="col-sm-6 col-lg-3">
                                        <p class="text-center">
                                            <strong>Active-Deposits</strong><br/>
                                            <strong class="h1 money no-wrap" style="font-size: 3em;">
                                                {{$_user->getActiveDepositsStr()}}
                                            </strong>
                                        </p>
                                    </div>
                                    <div class="col-sm-6 col-lg-3">
                                        <p class="text-center">
                                            <strong>Current-Balance:</strong><br/>
                                            <strong class="h1 money no-wrap" style="font-size: 3em;">
                                                {{$_user->getBalanceStr()}}
                                            </strong>
                                        </p>
                                    </div>
                                </div>
                                <hr/>
                                <div class="panel panel-warning">
                                    <form action="{{route('core.admin.user.reconcile-account',['user'=>$_user->uuid])}}" class="ajax-form panel-body" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-sm-5">
                                                <div class="form-group">
                                                    <label for="action" class="control-label col-sm-5 text-right">Action</label>
                                                    <div class="col-sm-7">
                                                        <select name="action" id="action" class="form-control">
                                                            <option></option>
                                                            <option value="credit">Credit Account</option>
                                                            <option value="debit">Debit Account</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-5">
                                                <div class="form-group">
                                                    <label for="amount" class="control-label col-sm-5 text-right">Amount</label>
                                                    <div class="col-sm-7">
                                                        <input name="amount" id="amount" type="number" min="0" step="any" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-2">
                                                <button type="submit" class="btn btn-primary form-control btn-block btn-sm">
                                                    <i class="fa fa-check"> Create Transaction</i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <hr/>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                        <tr>
                                            <th colspan="9"> Transactions (Net Total: {{$transactions->total()}})</th>
                                        </tr>
                                        <tr>
                                            <th width="4%">##</th>
                                            <th>Item</th>
                                            <th>Type</th>
                                            <th class="money">Old Acc. Bal.</th>
                                            <th class="money">Amount</th>
                                            <th class="money">New Acc. Bal.</th>
                                            <th>Date-Time</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @php $sn = end_sn($transactions) @endphp
                                        @forelse($transactions as $transaction)
                                            <tr class="{{$transaction->isCredit()? 'text-green' : 'text-warning'}}">
                                                <td>{{$sn--}}</td>
                                                <td class="no-wrap"><abbr title="{{$transaction->description}}">{{$transaction->itemDesc()}}</abbr></td>
                                                <td class="no-wrap">{{$transaction->effect()}}</td>
                                                <td class="money no-wrap">{{$transaction->oldBalanceStr()}}</td>
                                                <td class="money no-wrap">{{$transaction->amountStr()}}</td>
                                                <td class="money no-wrap">{{$transaction->newBalanceStr()}}</td>
                                                <td class="no-wrap">{{date_time_for_humans($transaction->created_at)}}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center">
                                                    <strong>
                                                        This user has no transactions yet.
                                                    </strong>
                                                </td>
                                            </tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <p class="text-center">{{$transactions->links()}}</p>
                            </div>
                        </div>
                        <div id="community" class="tab-pane tabs-up fade panel panel-default">
                            <div class="panel-body">
                                <p class="text-center">
                                    <strong>Referrer:</strong><br/>
                                    <strong class="h2 money no-wrap" style="font-size: 2em;">
                                        {!! is_object($_user->referrer) ? '<a href="'.$_user->referrer->admin_url.'">'.$_user->referrer->name.'</a>' : 'nil' !!}
                                    </strong>
                                </p>
                                <hr/>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                        <tr>
                                            <th colspan="9"> Referrals (Net Total: {{count($referrals)}})</th>
                                        </tr>
                                        <tr>
                                            <th width="4em">##</th>
                                            <th>Fullname</th>
                                            <th width="10%">Email Address</th>
                                            <th width="15%">Date/Time</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @forelse($referrals as $referral)
                                            <tr>
                                                <td>{{$loop->index+1}}</td>
                                                <td><a href="{{$referral->admin_url}}">{{$referral->fullname}} ({{$referral->username}})</a></td>
                                                <td>{{$referral->email}}</td>
                                                <td>{{date_time_for_humans($referral->created_at)}}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center">
                                                    <strong>
                                                        This user has no referrals yet.
                                                    </strong>
                                                </td>
                                            </tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div id="advanced" class="tab-pane tabs-up fade panel panel-warning">
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <form class="form-horizontal ajax-form" method="post" action="{{route('core.admin.user.change-password',['user'=>$_user->uuid])}}">
                                            <fieldset>
                                                <legend>Change Password for {{$_user->fullname}}</legend>
                                                <div class="form-group">
                                                    <label for="new_pswd" class="col-sm-3 control-label">New Password</label>
                                                    <div class="col-sm-9">
                                                        <input type="password" class="form-control" id="new_pswd" name="new_password" required>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="pswd_conf" class="col-sm-3 control-label">Confirm Password</label>
                                                    <div class="col-sm-9">
                                                        <input type="password" class="form-control" id="pswd_conf" name="new_password_confirmation" required>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <div class="col-sm-offset-3 col-sm-9">
                                                        <button type="submit" class="btn btn-primary">Change Account's Password</button>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
