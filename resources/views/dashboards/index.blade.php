@extends("layouts.adminindex")

@section("content")
     <!-- Start Page Content Area -->
        <div class="container-fluid">
            <div class="col-md-12">
                <div class="row mb-4">
                    <div class="col-lg-3 col-md-6 mb-2">
                        <div class="card shadow py-2 border-left-primarys">
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col">
                                        <h6 class="text-xs fw-bold text-primary text-uppercase mb-1">Active Branch</h6>
                                        <p id="activebranchcount" class="h5 text-muted mb-0">Loading ....</p>
                                </div>
                                <div class="col-auto">
                                        <i class="fas fa-store fa-2x text-secondary"></i>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 mb-2">
                        <div class="card shadow py-2 border-left-primarys">
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col">
                                        <h6 class="text-xs fw-bold text-primary text-uppercase mb-1">Active User</h6>
                                        <p id="activeusercount" class="h5 text-muted mb-0">Loading ....</p>
                                </div>
                                <div class="col-auto">
                                        <i class="fas fa-user fa-2x text-secondary"></i>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>

                     <div class="col-lg-3 col-md-6 mb-2">
                        <div class="card shadow py-2 border-left-primarys">
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col">
                                        <h6 class="text-xs fw-bold text-primary text-uppercase mb-1">Total Forms</h6>
                                        <p id="formcount" class="h5 text-muted mb-0">Loading ....</p>
                                </div>
                                <div class="col-auto">
                                        <i class="fas fa-file-alt fa-2x text-secondary"></i>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>

                     <div class="col-lg-3 col-md-6 mb-2">
                        <div class="card shadow py-2 border-left-primarys">
                            <div class="card-body">
                                <div class="row align-items-center">
                                <div class="col">
                                        <h6 class="text-xs fw-bold text-primary text-uppercase mb-1">Total Responders</h6>
                                        <p id="respondercount" class="h5 text-muted mb-0">Loading ....</p>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-address-book fa-2x text-secondary"></i>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="row g-3 mb-4">
                    <div class="col-xl-8">
                        <div class="card report-card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-0 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 pt-4 px-4">
                                <div>
                                    <h5 class="card-title mb-1"><i class="fas fa-list-ul text-primary me-2"></i>Forms Overview</h5>
                                    <p class="card-subtitle mb-0">Response အများဆုံးနှင့် လက်ရှိ Active ဖြစ်နေသော Form များကို အပေါ်ဆုံးစီထားပါသည်</p>
                                </div>
                                <!-- <span class="forms-count">4 Forms Published</span> -->
                            </div>
                            <div class="card-body px-4 pt-2">
                                <div class="table-responsive">
                                    <table class="table align-middle report-table trending-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Form Title</th>
                                                <th>Created By</th>
                                                <th>Total Responses</th>
                                                <th>Today</th>
                                                <!-- <th>Branches</th> -->
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="formchart">
                                            <!-- <tr>
                                                <td>1</td>
                                                <td><div class="form-title-cell"><strong>Customer Survey Form (2026)</strong><small>Published: 04 Nov 2026</small></div></td>
                                                <td>Pro1 Admin</td>
                                                <td><span class="response-badge blue">4,286</span></td>
                                                <td><strong class="today-count">186</strong></td>
                                                <td><strong>15</strong> <small>/ 16</small></td>
                                                <td class="text-center"><button type="button" class="btn btn-sm form-action blue" title="View report"><i class="fas fa-chart-pie"></i></button></td>
                                            </tr>
                                            <tr>
                                                <td>2</td>
                                                <td><div class="form-title-cell"><strong>PRO1 Global CV Form</strong><small>Published: 29 Oct 2026</small></div></td>
                                                <td>Khin Thandar Oo</td>
                                                <td><span class="response-badge green">2,940</span></td>
                                                <td><strong class="today-count active">98</strong></td>
                                                <td><strong>8</strong> <small>/ 16</small></td>
                                                <td class="text-center"><button type="button" class="btn btn-sm form-action green" title="View report"><i class="fas fa-chart-pie"></i></button></td>
                                            </tr>
                                            <tr>
                                                <td>3</td>
                                                <td><div class="form-title-cell"><strong>Delivery Service Form</strong><small>Published: 18 Oct 2026</small></div></td>
                                                <td>Operation Team</td>
                                                <td><span class="response-badge gray">2,118</span></td>
                                                <td><strong class="today-count">74</strong></td>
                                                <td><strong>12</strong> <small>/ 16</small></td>
                                                <td class="text-center"><button type="button" class="btn btn-sm form-action gray" title="View report"><i class="fas fa-chart-pie"></i></button></td>
                                            </tr>
                                            <tr>
                                                <td>4</td>
                                                <td><div class="form-title-cell"><strong>Store Visit Form</strong><small>Published: 02 Oct 2026</small></div></td>
                                                <td>Marketing Team</td>
                                                <td><span class="response-badge gray">1,376</span></td>
                                                <td><strong class="today-count">29</strong></td>
                                                <td><strong>6</strong> <small>/ 16</small></td>
                                                <td class="text-center"><button type="button" class="btn btn-sm form-action gray" title="View report"><i class="fas fa-chart-pie"></i></button></td>
                                            </tr> -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="card report-card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-0 d-flex justify-content-between align-items-start pt-4 px-4">
                                <div>
                                    <h5 class="card-title mb-1">Recent Submissions</h5>
                                    <p class="card-subtitle mb-0">Form အားလုံးမှ နောက်ဆုံးဝင်ရောက်ထားသော submissions</p>
                                </div>
                                <a href="javascript:void(0)" class="small text-decoration-none text-nowrap">View all</a>
                            </div>
                            <div class="card-body px-4 pt-2">
                                <div id="survey-response-chart" class="recent-list">
                                    <!-- <div class="recent-item"><span class="recent-icon"><i class="fas fa-user"></i></span><div class="recent-main"><strong>U Kyaw Zin</strong><small>#SR-12480 · Customer Survey</small><span><i class="fas fa-map-marker-alt"></i> Terminal M</span></div><time>5 min ago</time></div>
                                    <div class="recent-item"><span class="recent-icon"><i class="fas fa-user"></i></span><div class="recent-main"><strong>Daw Su Myat</strong><small>#SR-12479 · Delivery Feedback</small><span><i class="fas fa-map-marker-alt"></i> Lan Thit</span></div><time>18 min ago</time></div>
                                    <div class="recent-item"><span class="recent-icon anonymous"><i class="fas fa-user-secret"></i></span><div class="recent-main"><strong>Anonymous respondent</strong><small>#SR-12478 · Product Survey</small><span><i class="fas fa-map-marker-alt"></i> East Dagon</span></div><time>42 min ago</time></div>
                                    <div class="recent-item"><span class="recent-icon"><i class="fas fa-user"></i></span><div class="recent-main"><strong>Daw Aye Chan</strong><small>#SR-12477 · Service Review</small><span><i class="fas fa-map-marker-alt"></i> Nay Pyi Taw</span></div><time>1 hr ago</time></div>
                                    <div class="recent-item"><span class="recent-icon anonymous"><i class="fas fa-user-secret"></i></span><div class="recent-main"><strong>Anonymous respondent</strong><small>#SR-12476 · Store Visit Form</small><span><i class="fas fa-map-marker-alt"></i> Mawlamyine</span></div><time>3 hrs ago</time></div> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>



        </div>
     <!-- End Page Content Area -->
@endsection

@section("css")
<style>
    .report-demo { --report-primary: #4f46e5; --report-ink: #172033; --report-muted: #7c879d; color: var(--report-ink); }
    .report-kicker { color: var(--report-primary); font-size: .72rem; font-weight: 800; letter-spacing: .13em; }
    .demo-badge { font-size: .67rem; }
    .report-title { color: #172033; font-weight: 750; letter-spacing: -.025em; }
    .report-button { border-radius: 9px; padding: .58rem .9rem; }
    .filter-card, .report-card, .metric-card { border-radius: 14px; }
    .filter-label { display: block; color: #657087; font-size: .72rem; font-weight: 700; margin-bottom: .4rem; text-transform: uppercase; letter-spacing: .04em; }
    .filter-card .form-select, .filter-card .btn { border-radius: 8px; min-height: 42px; font-size: .88rem; }
    .metric-card { overflow: hidden; transition: transform .2s ease; }
    .metric-card:hover { transform: translateY(-2px); }
    .metric-card::before { content: ""; display: block; height: 3px; background: linear-gradient(90deg, var(--report-primary), #8b5cf6); }
    .metric-label { color: #7c879d; font-size: .72rem; font-weight: 800; letter-spacing: .055em; }
    .metric-value { color: #172033; font-weight: 750; letter-spacing: -.03em; }
    .metric-value small { color: #a0a8b7; font-size: .9rem; font-weight: 600; }
    .metric-change { font-size: .73rem; font-weight: 700; }
    .metric-change.positive, .trend-up { color: #16a36a; }
    .metric-change.neutral { color: #4f46e5; }
    .metric-period { color: #a0a8b7; font-size: .7rem; margin-left: .25rem; }
    .metric-icon { width: 46px; height: 46px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.15rem; }
    .icon-blue { background: #e8f1ff; color: #377cf6; }.icon-violet { background: #efebff; color: #7454e9; }.icon-green { background: #e4f8ef; color: #16a36a; }.icon-orange { background: #fff0df; color: #ed8b2d; }
    .report-card .card-title { color: #222b3d; font-size: 1rem; font-weight: 750; }
    .card-subtitle { color: #8a94a6; font-size: .77rem; }
    .info-chip { color: #4f46e5; background: #efefff; border-radius: 20px; padding: .35rem .6rem; font-size: .67rem; font-weight: 700; white-space: nowrap; }
    .info-chip i { font-size: .45rem; }
    .chart-large { height: 285px; }
    .daily-summary { border-top: 1px solid #edf0f4; display: flex; gap: 1rem; justify-content: space-between; margin-top: .8rem; padding-top: .8rem; }
    .daily-summary div { display: flex; flex-direction: column; }.daily-summary span { color: #929bad; font-size: .67rem; }.daily-summary strong { color: #384155; font-size: .76rem; margin-top: .15rem; }
    .report-table { color: #4f596d; font-size: .78rem; }
    .report-table thead th { color: #929bad; border-bottom-color: #edf0f4; font-size: .68rem; font-weight: 800; padding: .8rem .65rem; text-transform: uppercase; letter-spacing: .04em; white-space: nowrap; }
    .report-table tbody td { border-bottom-color: #f0f2f5; padding: .85rem .65rem; white-space: nowrap; }
    .report-table td small { color: #9aa2b1; }
    .forms-count { background: #f7f8fa; border: 1px solid #dfe3e9; border-radius: 6px; color: #333c4e; font-size: .67rem; font-weight: 750; padding: .3rem .55rem; }
    .trending-table tbody tr:nth-child(odd) { background: #fafbfc; }.trending-table tbody tr:hover { background: #f3f6fa; }
    .form-title-cell { min-width: 175px; }.form-title-cell strong, .form-title-cell small { display: block; }.form-title-cell strong { color: #1769dc; font-size: .76rem; }.form-title-cell small { color: #7f899a; font-size: .62rem; margin-top: .2rem; }
    .response-badge { border-radius: 6px; display: inline-block; font-size: .7rem; font-weight: 750; padding: .25rem .5rem; }.response-badge.blue { background: #e3efff; color: #1769dc; }.response-badge.green { background: #e2f5eb; color: #14865a; }.response-badge.gray { background: #edf0f4; color: #5f6878; }
    .today-count { color: #3478f6; font-size: .78rem; }.today-count.active { color: #15905e; }
    .form-action { align-items: center; background: #fff; border: 1px solid #dfe3e9; display: inline-flex; height: 30px; justify-content: center; padding: 0; width: 32px; }.form-action.blue { color: #1769dc; }.form-action.green { color: #14865a; }.form-action.gray { color: #667085; }.form-action:hover { background: #f5f7fa; border-color: #cfd5dd; }
    .status-pill { border-radius: 20px; display: inline-block; font-size: .65rem; font-weight: 700; padding: .27rem .55rem; }.status-pill.active { color: #148859; background: #e4f7ee; }.status-pill.quiet { color: #a26717; background: #fff3d8; }.status-pill.inactive { color: #8b5360; background: #f7e9ec; }
    .recent-list { display: flex; flex-direction: column; }.recent-item { align-items: center; border-bottom: 1px solid #edf0f4; display: grid; gap: .65rem; grid-template-columns: 34px minmax(0, 1fr) auto; padding: .78rem 0; }.recent-item:last-child { border-bottom: 0; }
    .recent-icon { align-items: center; background: #e8f1ff; border-radius: 50%; color: #377cf6; display: inline-flex; height: 34px; justify-content: center; width: 34px; }.recent-icon.anonymous { background: #f0f1f4; color: #7e8798; }
    .recent-main { min-width: 0; }.recent-main strong, .recent-main small, .recent-main span { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }.recent-main strong { color: #384155; font-size: .75rem; }.recent-main small { color: #8892a5; font-size: .65rem; margin-top: .13rem; }.recent-main span { color: #a0a8b7; font-size: .62rem; margin-top: .2rem; }.recent-main span i { margin-right: .25rem; }.recent-item time { color: #929bad; font-size: .64rem; white-space: nowrap; }
    .data-note { background: linear-gradient(100deg, #eef0ff, #f6f7ff); border-radius: 13px; color: #526077; }.data-note h6 { color: #343d63; font-size: .85rem; font-weight: 750; }.data-note p { font-size: .76rem; line-height: 1.7; }.note-icon { color: #625cdf; font-size: 1.1rem; }
    @media (max-width: 575.98px) { .report-title { font-size: 1.35rem; }.chart-large { height: 240px; }.metric-period { display: block; margin: .2rem 0 0; }.recent-item { grid-template-columns: 30px minmax(0, 1fr); }.recent-item time { grid-column: 2; } }
</style>
@endsection

