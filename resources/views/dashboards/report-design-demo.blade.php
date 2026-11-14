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
            <h3 class="report-title mb-1">Survey Performance Overview</h3>
            <p class="text-muted mb-0">Form အားလုံး၏ response, branch နှင့် completion အခြေအနေကို တစ်နေရာတည်းမှ ကြည့်ရှုနိုင်မည့် report ပုံစံ</p>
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
                            <p class="metric-label mb-2">TOTAL RESPONSES</p>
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
                            <p class="metric-label mb-2">ACTIVE FORMS</p>
                            <h3 class="metric-value mb-1">18 <small>/ 24</small></h3>
                            <span class="metric-change positive"><i class="fas fa-plus"></i> 3 forms</span>
                            <span class="metric-period">this month</span>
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
                            <p class="metric-label mb-2">AVG. COMPLETION RATE</p>
                            <h3 class="metric-value mb-1">84.6%</h3>
                            <span class="metric-change positive"><i class="fas fa-arrow-up"></i> 4.2%</span>
                            <span class="metric-period">vs previous period</span>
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
                            <p class="metric-label mb-2">BRANCH COVERAGE</p>
                            <h3 class="metric-value mb-1">15 <small>/ 16</small></h3>
                            <span class="metric-change neutral">93.8%</span>
                            <span class="metric-period">branches responded</span>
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
                        <h5 class="card-title mb-1">Response Trend</h5>
                        <p class="card-subtitle mb-0">နေ့အလိုက် response ဝင်ရောက်မှုနှင့် ယခင်ကာလ နှိုင်းယှဉ်ချက်</p>
                    </div>
                    <span class="info-chip"><i class="fas fa-circle me-1"></i> Current period</span>
                </div>
                <div class="card-body px-4">
                    <div class="chart-large"><canvas id="responseTrendChart"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card report-card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="card-title mb-1">Response Status</h5>
                    <p class="card-subtitle mb-0">Response data ပြည့်စုံမှု အချိုး</p>
                </div>
                <div class="card-body px-4">
                    <div class="chart-donut mx-auto"><canvas id="responseStatusChart"></canvas></div>
                    <div class="status-list mt-3">
                        <div><span><i class="status-dot dot-green"></i>Complete</span><strong>10,558 <small>84.6%</small></strong></div>
                        <div><span><i class="status-dot dot-orange"></i>Partial</span><strong>1,260 <small>10.1%</small></strong></div>
                        <div><span><i class="status-dot dot-gray"></i>No contact info</span><strong>662 <small>5.3%</small></strong></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-xl-6">
            <div class="card report-card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-start pt-4 px-4">
                    <div>
                        <h5 class="card-title mb-1">Top Forms by Responses</h5>
                        <p class="card-subtitle mb-0">Response အများဆုံး Form များ</p>
                    </div>
                    <a href="javascript:void(0)" class="small text-decoration-none">View all</a>
                </div>
                <div class="card-body px-4">
                    <div class="chart-medium"><canvas id="topFormsChart"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card report-card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-start pt-4 px-4">
                    <div>
                        <h5 class="card-title mb-1">Branch Performance</h5>
                        <p class="card-subtitle mb-0">Branch အလိုက် response နှင့် coverage နှိုင်းယှဉ်ချက်</p>
                    </div>
                    <span class="small text-muted">Top 5 branches</span>
                </div>
                <div class="card-body px-4 pt-2">
                    <div class="table-responsive">
                        <table class="table align-middle report-table mb-0">
                            <thead><tr><th>Branch</th><th>Responses</th><th>Share</th><th>Trend</th></tr></thead>
                            <tbody>
                                <tr><td><span class="rank">1</span>Terminal M</td><td><strong>2,840</strong></td><td><div class="progress"><div class="progress-bar" style="width: 82%"></div></div><small>22.8%</small></td><td><span class="trend-up">+18.2%</span></td></tr>
                                <tr><td><span class="rank">2</span>Lan Thit</td><td><strong>2,215</strong></td><td><div class="progress"><div class="progress-bar" style="width: 64%"></div></div><small>17.7%</small></td><td><span class="trend-up">+9.4%</span></td></tr>
                                <tr><td><span class="rank">3</span>East Dagon</td><td><strong>1,920</strong></td><td><div class="progress"><div class="progress-bar" style="width: 55%"></div></div><small>15.4%</small></td><td><span class="trend-up">+6.8%</span></td></tr>
                                <tr><td><span class="rank">4</span>Mawlamyine</td><td><strong>1,645</strong></td><td><div class="progress"><div class="progress-bar" style="width: 47%"></div></div><small>13.2%</small></td><td><span class="trend-down">-2.1%</span></td></tr>
                                <tr><td><span class="rank">5</span>Nay Pyi Taw</td><td><strong>1,310</strong></td><td><div class="progress"><div class="progress-bar" style="width: 38%"></div></div><small>10.5%</small></td><td><span class="trend-up">+3.6%</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card report-card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 pt-4 px-4">
            <div>
                <h5 class="card-title mb-1">Form Performance Details</h5>
                <p class="card-subtitle mb-0">Form တစ်ခုချင်းစီ၏ အဓိက performance data</p>
            </div>
            <div class="input-group search-box">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0" placeholder="Search form...">
            </div>
        </div>
        <div class="card-body px-4 pt-2">
            <div class="table-responsive">
                <table class="table align-middle report-table detail-table mb-0">
                    <thead><tr><th>Form name</th><th>Status</th><th>Responses</th><th>Completion</th><th>Branches</th><th>Last response</th><th></th></tr></thead>
                    <tbody>
                        <tr><td><div class="form-name"><span class="form-icon bg-primary-subtle text-primary"><i class="fas fa-smile"></i></span><div><strong>Customer Satisfaction Survey</strong><small>12 questions · Rating & choice</small></div></div></td><td><span class="status-pill active">Active</span></td><td><strong>4,286</strong></td><td><strong>91.2%</strong><div class="mini-progress"><span style="width:91.2%"></span></div></td><td>15 / 16</td><td>5 min ago</td><td><i class="fas fa-ellipsis-h text-muted"></i></td></tr>
                        <tr><td><div class="form-name"><span class="form-icon bg-success-subtle text-success"><i class="fas fa-truck"></i></span><div><strong>Delivery Service Feedback</strong><small>8 questions · Choice & text</small></div></div></td><td><span class="status-pill active">Active</span></td><td><strong>3,124</strong></td><td><strong>86.4%</strong><div class="mini-progress"><span style="width:86.4%"></span></div></td><td>12 / 16</td><td>18 min ago</td><td><i class="fas fa-ellipsis-h text-muted"></i></td></tr>
                        <tr><td><div class="form-name"><span class="form-icon bg-warning-subtle text-warning"><i class="fas fa-box-open"></i></span><div><strong>Product Experience Survey</strong><small>15 questions · Mixed types</small></div></div></td><td><span class="status-pill active">Active</span></td><td><strong>2,708</strong></td><td><strong>78.9%</strong><div class="mini-progress"><span style="width:78.9%"></span></div></td><td>14 / 16</td><td>32 min ago</td><td><i class="fas fa-ellipsis-h text-muted"></i></td></tr>
                        <tr><td><div class="form-name"><span class="form-icon bg-secondary-subtle text-secondary"><i class="fas fa-headset"></i></span><div><strong>After-sales Service Review</strong><small>10 questions · Rating & text</small></div></div></td><td><span class="status-pill draft">Paused</span></td><td><strong>1,498</strong></td><td><strong>72.5%</strong><div class="mini-progress"><span style="width:72.5%"></span></div></td><td>9 / 16</td><td>2 days ago</td><td><i class="fas fa-ellipsis-h text-muted"></i></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card data-note border-0">
        <div class="card-body d-flex gap-3 align-items-start">
            <span class="note-icon"><i class="fas fa-info-circle"></i></span>
            <div>
                <h6 class="mb-1">Demo report တွင် ထည့်သွင်းပြသထားသည့် data များ</h6>
                <p class="mb-0">Form / Branch / Date / Status filters, total responses, active forms, completion rate, branch coverage, daily response trend, complete/partial status, top forms, branch ranking နှင့် form တစ်ခုချင်းစီ၏ performance details များ ပါဝင်ပါသည်။ ယခုမြင်နေရသော ကိန်းဂဏန်းများသည် design review အတွက် sample data များဖြစ်ပါသည်။</p>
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
    .chart-large { height: 285px; }.chart-medium { height: 285px; }.chart-donut { height: 210px; max-width: 250px; }
    .status-list > div { display: flex; align-items: center; justify-content: space-between; padding: .58rem 0; border-top: 1px solid #f0f2f6; font-size: .8rem; }
    .status-list strong { color: #384155; }.status-list small { color: #9aa2b1; font-weight: 500; margin-left: .25rem; }
    .status-dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: .5rem; }.dot-green { background: #27b777; }.dot-orange { background: #f0a044; }.dot-gray { background: #c6cbd5; }
    .report-table { color: #4f596d; font-size: .78rem; }
    .report-table thead th { color: #929bad; border-bottom-color: #edf0f4; font-size: .68rem; font-weight: 800; padding: .8rem .65rem; text-transform: uppercase; letter-spacing: .04em; white-space: nowrap; }
    .report-table tbody td { border-bottom-color: #f0f2f5; padding: .85rem .65rem; white-space: nowrap; }
    .rank { align-items: center; background: #f0f2f7; border-radius: 50%; color: #727d91; display: inline-flex; font-size: .65rem; font-weight: 700; height: 24px; justify-content: center; margin-right: .55rem; width: 24px; }
    .report-table .progress { display: inline-flex; height: 5px; width: 70px; margin-right: .4rem; vertical-align: middle; background: #eef0f5; }.report-table .progress-bar { background: #6963e8; border-radius: 10px; }
    .report-table td small { color: #9aa2b1; }.trend-up, .trend-down { font-size: .72rem; font-weight: 700; }.trend-down { color: #e05260; }
    .search-box { max-width: 240px; }.search-box .form-control, .search-box .input-group-text { font-size: .8rem; }
    .form-name { display: flex; align-items: center; gap: .7rem; min-width: 250px; }.form-name strong, .form-name small { display: block; }.form-name strong { color: #333c4f; font-size: .78rem; }.form-name small { font-size: .67rem; margin-top: .16rem; }
    .form-icon { width: 34px; height: 34px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; }
    .status-pill { border-radius: 20px; display: inline-block; font-size: .67rem; font-weight: 700; padding: .27rem .55rem; }.status-pill.active { color: #148859; background: #e4f7ee; }.status-pill.draft { color: #7e8798; background: #eef0f3; }
    .mini-progress { background: #edf0f4; border-radius: 10px; height: 4px; margin-top: .35rem; width: 75px; }.mini-progress span { background: #55bd8d; border-radius: inherit; display: block; height: 100%; }
    .data-note { background: linear-gradient(100deg, #eef0ff, #f6f7ff); border-radius: 13px; color: #526077; }.data-note h6 { color: #343d63; font-size: .85rem; font-weight: 750; }.data-note p { font-size: .76rem; line-height: 1.7; }.note-icon { color: #625cdf; font-size: 1.1rem; }
    @media (max-width: 575.98px) { .report-title { font-size: 1.35rem; }.chart-large, .chart-medium { height: 240px; }.metric-period { display: block; margin: .2rem 0 0; } }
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

    new Chart(document.getElementById('responseTrendChart'), {
        type: 'line',
        data: {
            labels: ['Nov 1', 'Nov 2', 'Nov 3', 'Nov 4', 'Nov 5', 'Nov 6', 'Nov 7', 'Nov 8', 'Nov 9', 'Nov 10', 'Nov 11', 'Nov 12', 'Nov 13', 'Nov 14'],
            datasets: [{ label: 'Responses', data: [620, 710, 680, 845, 790, 920, 870, 1040, 980, 1120, 1060, 1180, 1095, 1250], borderColor: '#5851df', backgroundColor: 'rgba(88,81,223,.10)', fill: true, tension: .38, pointRadius: 0, pointHoverRadius: 4, borderWidth: 2.5 }]
        },
        options: baseOptions
    });

    new Chart(document.getElementById('responseStatusChart'), {
        type: 'doughnut',
        data: { labels: ['Complete', 'Partial', 'No contact info'], datasets: [{ data: [84.6, 10.1, 5.3], backgroundColor: ['#27b777', '#f0a044', '#c6cbd5'], borderWidth: 0, hoverOffset: 3 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '72%', plugins: { legend: { display: false }, tooltip: { callbacks: { label: function(context) { return ' ' + context.label + ': ' + context.raw + '%'; } } } } }
    });

    new Chart(document.getElementById('topFormsChart'), {
        type: 'bar',
        data: {
            labels: ['Customer Satisfaction', 'Delivery Service', 'Product Experience', 'After-sales Service', 'Store Visit'],
            datasets: [{ data: [4286, 3124, 2708, 1498, 864], backgroundColor: ['#5851df', '#6d67e8', '#8580ef', '#a09cf3', '#b9b6f6'], borderRadius: 6, barThickness: 18 }]
        },
        options: { ...baseOptions, indexAxis: 'y', scales: { x: { beginAtZero: true, grid: { color: gridColor }, ticks: { color: tickColor, font: { size: 10 } }, border: { display: false } }, y: { grid: { display: false }, ticks: { color: '#5f697c', font: { size: 10 } }, border: { display: false } } } }
    });
});
</script>
@endsection
