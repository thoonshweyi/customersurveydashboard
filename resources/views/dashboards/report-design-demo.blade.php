@extends("layouts.adminindex")

@section("caption", "Report Design Demo")

@section("content")
<div class="container-fluid report-demo pb-4">
    <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="report-kicker">REPORT CENTER</span>
                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis demo-badge">Design Demo</span>
            </div>
            <h3 class="report-title mb-1">All Forms Submission Overview</h3>
            <p class="text-muted mb-0">Form အမျိုးအစားနှင့် question မတူညီမှုများအပေါ် မမူတည်ဘဲ submission activity အားလုံးကို ခြုံငုံကြည့်ရှုနိုင်မည့် report ပုံစံ</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button type="button" class="btn btn-light border report-button">
                <i class="far fa-calendar-alt me-2"></i>01 Nov 2026 - 14 Nov 2026
            </button>
            <button type="button" class="btn btn-primary report-button">
                <i class="fas fa-download me-2"></i>Export Report
            </button>
        </div>
    </div>

    <div class="card filter-card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="row g-3 align-items-end">
                <div class="col-xl-3 col-md-6">
                    <label class="filter-label">Form</label>
                    <select class="form-select">
                        <option>All Forms</option>
                        <option>Customer Satisfaction Survey</option>
                        <option>Delivery Service Feedback</option>
                        <option>Product Experience Survey</option>
                    </select>
                </div>
                <div class="col-xl-3 col-md-6">
                    <label class="filter-label">Branch</label>
                    <select class="form-select">
                        <option>All Branches</option>
                        <option>Lan Thit</option>
                        <option>Terminal M</option>
                        <option>East Dagon</option>
                    </select>
                </div>
                <div class="col-xl-2 col-md-4">
                    <label class="filter-label">Period</label>
                    <select class="form-select">
                        <option>Last 14 days</option>
                        <option>Last 30 days</option>
                        <option>This quarter</option>
                    </select>
                </div>
                <div class="col-xl-2 col-md-4">
                    <label class="filter-label">Status</label>
                    <select class="form-select">
                        <option>All Status</option>
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>
                </div>
                <div class="col-xl-2 col-md-4 d-grid">
                    <button type="button" class="btn btn-dark"><i class="fas fa-filter me-2"></i>Apply Filter</button>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="metric-card card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="metric-label mb-2">TOTAL SUBMISSIONS</p>
                            <h3 class="metric-value mb-1">12,480</h3>
                            <span class="metric-change positive"><i class="fas fa-arrow-up"></i> 12.5%</span>
                            <span class="metric-period">vs previous period</span>
                        </div>
                        <span class="metric-icon icon-blue"><i class="fas fa-comment-dots"></i></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="metric-card card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="metric-label mb-2">TODAY'S SUBMISSIONS</p>
                            <h3 class="metric-value mb-1">186</h3>
                            <span class="metric-change positive"><i class="fas fa-arrow-up"></i> 14.8%</span>
                            <span class="metric-period">vs yesterday</span>
                        </div>
                        <span class="metric-icon icon-violet"><i class="fas fa-file-alt"></i></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="metric-card card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="metric-label mb-2">ACTIVE FORMS</p>
                            <h3 class="metric-value mb-1">18 <small>/ 24</small></h3>
                            <span class="metric-change neutral">6 forms</span>
                            <span class="metric-period">received today</span>
                        </div>
                        <span class="metric-icon icon-green"><i class="fas fa-check-circle"></i></span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="metric-card card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="metric-label mb-2">ACTIVE BRANCHES</p>
                            <h3 class="metric-value mb-1">15 <small>/ 16</small></h3>
                            <span class="metric-change neutral">93.8%</span>
                            <span class="metric-period">submitted in period</span>
                        </div>
                        <span class="metric-icon icon-orange"><i class="fas fa-store"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-8">
            <div class="card report-card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-start pt-4 px-4">
                    <div>
                        <h5 class="card-title mb-1"><i class="fas fa-chart-bar text-primary me-2"></i>Submissions by Branch</h5>
                        <p class="card-subtitle mb-0">ရွေးချယ်ထားသည့်ကာလအတွင်း Form အားလုံးမှရရှိသော branch အလိုက် submission စုစုပေါင်း</p>
                    </div>
                    <span class="info-chip">All Forms</span>
                </div>
                <div class="card-body px-4">
                    <div class="chart-large"><canvas id="branchSubmissionsChart"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card report-card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-start pt-4 px-4">
                    <div>
                        <h5 class="card-title mb-1"><i class="fas fa-chart-line text-primary me-2"></i>Daily Submission Trend</h5>
                        <p class="card-subtitle mb-0">Form အားလုံး၏ နေ့စဉ် submission စုစုပေါင်း</p>
                    </div>
                    <span class="small text-muted text-nowrap">နောက်ဆုံး ၇ ရက်</span>
                </div>
                <div class="card-body px-4">
                    <div class="chart-large"><canvas id="dailySubmissionChart"></canvas></div>
                    <div class="daily-summary">
                        <div><span>Daily average</span><strong>113</strong></div>
                        <div><span>Highest day</span><strong>Saturday · 142</strong></div>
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
                    <span class="forms-count">4 Forms Published</span>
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
                                    <th>Branches</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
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
                                </tr>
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
                    <div class="recent-list">
                        <div class="recent-item"><span class="recent-icon"><i class="fas fa-user"></i></span><div class="recent-main"><strong>U Kyaw Zin</strong><small>#SR-12480 · Customer Survey</small><span><i class="fas fa-map-marker-alt"></i> Terminal M</span></div><time>5 min ago</time></div>
                        <div class="recent-item"><span class="recent-icon"><i class="fas fa-user"></i></span><div class="recent-main"><strong>Daw Su Myat</strong><small>#SR-12479 · Delivery Feedback</small><span><i class="fas fa-map-marker-alt"></i> Lan Thit</span></div><time>18 min ago</time></div>
                        <div class="recent-item"><span class="recent-icon anonymous"><i class="fas fa-user-secret"></i></span><div class="recent-main"><strong>Anonymous respondent</strong><small>#SR-12478 · Product Survey</small><span><i class="fas fa-map-marker-alt"></i> East Dagon</span></div><time>42 min ago</time></div>
                        <div class="recent-item"><span class="recent-icon"><i class="fas fa-user"></i></span><div class="recent-main"><strong>Daw Aye Chan</strong><small>#SR-12477 · Service Review</small><span><i class="fas fa-map-marker-alt"></i> Nay Pyi Taw</span></div><time>1 hr ago</time></div>
                        <div class="recent-item"><span class="recent-icon anonymous"><i class="fas fa-user-secret"></i></span><div class="recent-main"><strong>Anonymous respondent</strong><small>#SR-12476 · Store Visit Form</small><span><i class="fas fa-map-marker-alt"></i> Mawlamyine</span></div><time>3 hrs ago</time></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card data-note border-0">
        <div class="card-body d-flex gap-3 align-items-start">
            <span class="note-icon"><i class="fas fa-info-circle"></i></span>
            <div>
                <h6 class="mb-1">Demo report တွင် ထည့်သွင်းပြသထားသည့် data များ</h6>
                <p class="mb-0">Form / Branch / Date filters, total submissions, today's submissions, active forms, active branches, branch-wise totals, daily submission trend, Forms Overview နှင့် recent submissions များ ပါဝင်ပါသည်။ Forms Overview တွင် Form အားလုံးကို Title, Created By, Published Date, Total Responses, Today Responses, Branches နှင့် Action တူညီသော columns များဖြင့် ပြထားပါသည်။ ယခုကိန်းဂဏန်းများသည် design review အတွက် sample data များဖြစ်ပါသည်။</p>
            </div>
        </div>
    </div>
</div>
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

@section("scripts")
<script>
document.addEventListener('DOMContentLoaded', function () {
    const gridColor = '#edf0f5';
    const tickColor = '#919aaa';
    const baseOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { backgroundColor: '#172033', padding: 10, titleFont: { size: 11 }, bodyFont: { size: 11 } } },
        scales: { x: { grid: { display: false }, ticks: { color: tickColor, font: { size: 10 } }, border: { display: false } }, y: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor, font: { size: 10 }, precision: 0 }, border: { display: false } } }
    };

    new Chart(document.getElementById('branchSubmissionsChart'), {
        type: 'bar',
        data: {
            labels: ['Terminal M', 'Lan Thit', 'East Dagon', 'Mawlamyine', 'Nay Pyi Taw', 'Bago', 'South Dagon', 'Danyin Gone'],
            datasets: [{ label: 'Submissions', data: [2840, 2215, 1920, 1645, 1310, 1085, 870, 595], backgroundColor: '#3478f6', borderRadius: 6, barThickness: 24 }]
        },
        options: baseOptions
    });

    new Chart(document.getElementById('dailySubmissionChart'), {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{ label: 'Submissions', data: [72, 89, 78, 121, 103, 142, 135], borderColor: '#3478f6', backgroundColor: 'rgba(52,120,246,.12)', fill: true, tension: .38, pointRadius: 2, pointHoverRadius: 4, borderWidth: 2.5 }]
        },
        options: baseOptions
    });
});
</script>
@endsection
