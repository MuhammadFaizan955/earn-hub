<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - EarnHub</title>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/styles.css') }}">
    <script defer src="{{ asset('asset/shared.js') }}"></script>
    <script defer src="{{ asset('asset/admin.js') }}"></script>
</head>
<body>
    <div class="container">
        <header>
            <nav class="navbar">
                <div class="nav-brand">
                    <h2><a href="{{ route('admin.index') }}" style="color: white; text-decoration: none;">EarnHub</a></h2>
                </div>
                <div class="nav-links" id="nav-links"></div>
            </nav>
        </header>

        <main>
            <div class="hero-section" style="padding-bottom:1rem;">
                <h1>Owner Dashboard</h1>
                <p>Manage users, ads, and withdrawals</p>
            </div>

            <div class="admin-stats">
                <div class="admin-stat">
                    <div class="admin-stat-label">Total Users</div>
                    @if ($planRequests->isNotEmpty())
                    @foreach ($planRequests as $request)
                        <div class="admin-stat-value" id="stat-total-users">{{ $request->user->username }}</div>
                    @endforeach

                    @endif
                    <div class="admin-stat-value" id="stat-total-users">0</div>
                </div>
                <div class="admin-stat">
                    <div class="admin-stat-label">Total Earned (All)</div>
                    <div class="admin-stat-value" id="stat-total-earned">Rs. 0.00</div>
                </div>
                <div class="admin-stat">
                    <div class="admin-stat-label">Pending Withdrawals</div>
                    <div class="admin-stat-value" id="stat-pending-withdrawals">0</div>
                </div>
                <div class="admin-stat">
                    <div class="admin-stat-label">Active Ads</div>
                    <div class="admin-stat-value" id="stat-active-ads">0</div>
                </div>
                <div class="admin-stat">
                    <div class="admin-stat-label">Pending Plan Requests</div>
                    <div class="admin-stat-value" id="stat-pending-plans">0</div>
                </div>
            </div>
{{-- Plan Requests --}}
            <div class="dashboard-grid">
                <div class="dashboard-card admin-section">
                    <h3>Plan Requests</h3>
                    <div id="plan-requests-container" class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Plan</th>
                                    <th>Amount</th>
                                    <th>Transaction ID</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="plan-requests-table-body">
                                @if ($planRequests->isNotEmpty())
                @foreach ($planRequests as $request)
                    <tr>
                        <td>{{ $request->user->username }}</td>
                        <td>{{ $request->plan->name }}</td>
                        <td>{{ $request->amount }}</td>
                        <td>{{ $request->txn_id }}</td>
                      <td>
    @if ($request->status == 'pending')
        <button class="btn-approve" onclick="approvePlanRequest({{ $request->id }})">Approve</button>
        <button class="btn-reject" onclick="rejectPlanRequest({{ $request->id }})">Reject</button>
    @else
        <span class="text-muted">No Actions</span>
    @endif
</td>

                    </tr>

                @endforeach
            @else
                <tr>
                    <td colspan="6" style="text-align: center;">No pending plan requests</td>
                </tr>
            @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>

                {{-- /User Requests --}}
                <div class="dashboard-card admin-section">
                    <h3>Users</h3>
                    <div class="form-group">
                        <input type="text" id="user-search" placeholder="Search by username or email">
                    </div>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Balance</th>
                                    <th>Total Earned</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody id="users-table">
                                @if ($planRequests->isNotEmpty())
                @foreach ($planRequests as $request)
                    <tr>
                        <td>{{ $request->user->username }}</td>
                         <td>{{ $request->user->email }}</td>
                        <td>{{ $request->user->balance }}</td>
                        <td>{{ $request->user->total_earned }}</td>
                        <td>{{ $request->user->role }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5" style="text-align: center;">No users found.</td>
                </tr>
            @endif
                            </tbody>

                        </table>
                    </div>
                </div>

                <div class="dashboard-card admin-section">
                    <h3>Ads</h3>
                    <form id="ad-form">
                        <div class="form-group"><label>Title</label><input id="ad-title" required></div>
                        <div class="form-group"><label>Description</label><input id="ad-description" required></div>
                        <div class="form-group"><label>Watch Duration (sec)</label><input id="ad-duration" type="number" min="5" max="120" value="15" required></div>
                        <div class="form-group"><label>Reward Amount</label><input id="ad-reward" type="number" min="0.1" step="0.01" value="1" required></div>
                        <button class="btn btn-primary" type="submit">Add / Update Ad</button>
                        <input type="hidden" id="ad-id">
                    </form>
                    <div class="table-container" style="margin-top: 1rem;">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Duration</th>
                                    <th>Reward</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ads-table"></tbody>
                        </table>
                    </div>
                </div>

                <div class="dashboard-card admin-section">
                    <h3>Withdrawals</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Account</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                                @if ($withdrawals->isNotEmpty())
                @foreach ($withdrawals as $withdrawal)
                    <tr>
                        <td>{{ $withdrawal->user->username }}</td>
                        <td>{{ $withdrawal->amount }}</td>
                        <td>{{ $withdrawal->method }}</td>
                        <td>{{ $withdrawal->account }}</td>
                       <td>
                                            @if ($withdrawal->status == 'pending')
                                            <span class="badge bg-danger">Pending</span>
                                            @elseif  ($withdrawal->status == 'approved')
                                            <span class="badge bg-secondary">Shipped</span>
                                           @elseif ($withdrawal->status == 'reject')
                                           <span class="badge bg-success">Deliverd</span>
                                            @endif
                                        </td>

                    </tr>
                @endforeach
            {{-- </thead>
            <tbody id="withdrawals-admin-table">
                @foreach ($withdrawals as $withdrawal)
                    <tr>
                        <td>{{ $withdrawal->user->name }}</td>
                        <td>{{ $withdrawal->amount }}</td>
                        <td>{{ $withdrawal->method }}</td>
                        <td>{{ $withdrawal->account }}</td>
                        <td>{{ $withdrawal->status }}</td>

                    </tr> --}}
        @else
            <tr>
                <td colspan="6" style="text-align: center;">No withdrawals found.</td>
            </tr>
        @endif
            </tbody>
        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
