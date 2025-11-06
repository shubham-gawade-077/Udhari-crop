@extends('layouts.app')

@section('title', config('app.name', 'Udharicrop') . ' | CRM Dashboard')

@section('content')
<div class="row mb-3">
    <div class="col">
        <div class="card bg-100 shadow-none border">
            <div class="row gx-0 flex-between-center">
                <div class="col-sm-auto d-flex align-items-center">
                    <img class="ms-n2" src="{{ asset('assets/images/illustrations/crm-bar-chart.png')}}" alt="" width="90" />
                    <div>
                        <h6 class="text-primary fs-10 mb-0">Welcome to </h6>
                        <h4 class="text-primary fw-bold mb-0">{{ env('APP_NAME', 'Udharicrop') }} <span class="text-info fw-medium">CRM</span></h4>
                    </div>
                    <img class="ms-n4 d-md-none d-lg-block" src="{{ asset('assets/images/illustrations/crm-line-chart.png')}}" alt="" width="150" />
                </div>
                <div class="col-md-auto p-3">
                    <form class="row align-items-center g-3">
                        <div class="col-auto">
                            <h6 class="text-700 mb-0">Showing Data For: </h6>
                        </div>
                        <div class="col-md-auto position-relative">
                            <input class="form-control form-control-sm datetimepicker ps-4" id="CRMDateRange" type="text" data-options="{&quot;mode&quot;:&quot;range&quot;,&quot;dateFormat&quot;:&quot;M d&quot;,&quot;disableMobile&quot;:true , &quot;defaultDate&quot;: [&quot;Aug 26&quot;, &quot;Sep 02&quot;] }" />
                            <span class="fas fa-calendar-alt text-primary position-absolute top-50 translate-middle-y ms-2"> </span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3 g-3">
	<div class="col-lg-12 col-xxl-9">
		<div class="card mb-3">
			<div class="card-body">
				
					<div class="row">
						<select id="dashboardFilter" class="form-select w-auto mb-2">
  						<option value="all">All</option>
  						<option value="today">Today</option>
					</select>
					</div>
					<div id="customer-table" class="row">
					<div class="col-lg-4 border-end-lg border-bottom border-bottom-lg-0 pb-3 pb-lg-0 mb-2">
						<div class="d-flex flex-between-center mb-3">
							<div class="d-flex align-items-center">
								<div class="icon-item icon-item-sm bg-primary-subtle shadow-none me-2 bg-primary-subtle">
									<span class="fs-11 fas fa-user text-info"></span>
								</div>
								<h6 class="mb-0">New Customer</h6>
							</div>
							<div class="dropdown font-sans-serif btn-reveal-trigger">
								<button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-new-contact" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
									<span class="fas fa-ellipsis-h fs-11"></span>
								</button>
								<div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-new-contact">
									<a class="dropdown-item" href="#!">View</a>
									<a class="dropdown-item" href="#!">Export</a>
									<div class="dropdown-divider"></div>
									<a class="dropdown-item text-danger" href="#!">Remove</a>
								</div>
							</div>
						</div>
						<div class="d-flex">
							<div class="d-flex">
								<p id="customerCount" class="font-sans-serif lh-1 mb-1 fs-5 pe-2">{{ $data['customers'] }}</p>
								<div class="d-flex flex-column">
									<span class="me-1 text-success fas fa-caret-up text-primary"></span>
									<p class="fs-11 mb-0 text-nowrap">2500 vs 2683 </p>
								</div>
							</div>
							<div class="echart-crm-statistics w-100 ms-2" data-echart-responsive="true" data-echarts='{"tooltip":{"trigger":"axis"},"xAxis":{"type":"category","data":["June 01","June 02","June 03","June 04","June 05","June 06","June 07"]},"series":[{"type":"line","data":[220,230,150,175,200,170,70,160],"color":"#2c7be5","areaStyle":{"color":{"colorStops":[{"offset":0,"color":"#2c7be53A"},{"offset":1,"color":"#2c7be50A"}]}}}],"grid":{"bottom":"-10px"}}'></div>
						</div>
					</div>
					<div class="col-lg-4 border-end-lg border-bottom border-bottom-lg-0 py-3 py-lg-0 mb-2">
						<div class="d-flex flex-between-center mb-3">
							<div class="d-flex align-items-center">
								<div class="icon-item icon-item-sm bg-primary-subtle shadow-none me-2 bg-info-subtle">
									<span class="fs-11 fas fa-user-tie text-info"></span>
								</div>
								<h6 class="mb-0">New Clients</h6>
							</div>
							<div class="dropdown font-sans-serif btn-reveal-trigger">
								<button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-new-users" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
									<span class="fas fa-ellipsis-h fs-11"></span>
								</button>
								<div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-new-users">
									<a class="dropdown-item" href="#!">View</a>
									<a class="dropdown-item" href="#!">Export</a>
									<div class="dropdown-divider"></div>
									<a class="dropdown-item text-danger" href="#!">Remove</a>
								</div>
							</div>
						</div>
						<div class="d-flex">
							<div class="d-flex">
								<p id="clientCount" class="font-sans-serif lh-1 mb-1 fs-5 pe-2">{{ $data['clients'] }}</p>
								<div class="d-flex flex-column">
									<span class="me-1 text-success fas fa-caret-up text-success"></span>
									<p class="fs-11 mb-0 text-nowrap">1635 vs 863 </p>
								</div>
							</div>
							<div class="echart-crm-statistics w-100 ms-2" data-echart-responsive="true" data-echarts='{"tooltip":{"trigger":"axis"},"xAxis":{"type":"category","data":["June 01","June 02","June 03","June 04","June 05","June 06","June 07"]},"series":[{"type":"line","data":[90,160,150,120,230,155,220,240],"color":"#27bcfd","areaStyle":{"color":{"colorStops":[{"offset":0,"color":"#27bcfd3A"},{"offset":1,"color":"#27bcfd0A"}]}}}],"grid":{"bottom":"-10px"}}'></div>
						</div>
					</div>
					<div class="col-lg-4 border-end-lg border-bottom border-bottom-lg-0 pt-3 pt-lg-0 mb-2">
						<div class="d-flex flex-between-center mb-3">
							<div class="d-flex align-items-center">
								<div class="icon-item icon-item-sm bg-primary-subtle shadow-none me-2 bg-success-subtle">
									<span class="fs-11 fas fa-bolt text-success"></span>
								</div>
								<h6 class="mb-0">New Leads</h6>
							</div>
							<div class="dropdown font-sans-serif btn-reveal-trigger">
								<button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-new-leads" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
									<span class="fas fa-ellipsis-h fs-11"></span>
								</button>
								<div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-new-leads">
									<a class="dropdown-item" href="#!">View</a>
									<a class="dropdown-item" href="#!">Export</a>
									<div class="dropdown-divider"></div>
									<a class="dropdown-item text-danger" href="#!">Remove</a>
								</div>
							</div>
						</div>
						<div class="d-flex">
							<div class="d-flex">
								<p id="leadCount" class="font-sans-serif lh-1 mb-1 fs-5 pe-2">{{ $data['leads'] }}</p>
								<div class="d-flex flex-column">
									<span class="me-1 text-success fas fa-caret-down text-danger"></span>
									<p class="fs-11 mb-0 text-nowrap">1423 vs 256 </p>
								</div>
							</div>
							<div class="echart-crm-statistics w-100 ms-2" data-echart-responsive="true" data-echarts='{"tooltip":{"trigger":"axis"},"xAxis":{"type":"category","data":["June 01","June 02","June 03","June 04","June 05","June 06","June 07"]},"series":[{"type":"line","data":[200,150,175,130,150,115,130,100],"color":"#00d27a","areaStyle":{"color":{"colorStops":[{"offset":0,"color":"#00d27a3A"},{"offset":1,"color":"#00d27a0A"}]}}}],"grid":{"bottom":"-10px"}}'></div>
						</div>
					</div>
					<div class="col-lg-4 border-end-lg border-bottom border-bottom-lg-0 pt-3 pt-lg-0 mt-2">
						<div class="d-flex flex-between-center mb-3">
							<div class="d-flex align-items-center">
								<div class="icon-item icon-item-sm bg-primary-subtle shadow-none me-2 bg-danger-subtle">
									<span class="fs-11 fas fa-industry text-danger"></span>
								</div>
								<h6 class="mb-0">New Industries</h6>
							</div>
							<div class="dropdown font-sans-serif btn-reveal-trigger">
								<button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-new-leads" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
									<span class="fas fa-ellipsis-h fs-11"></span>
								</button>
								<div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-new-leads">
									<a class="dropdown-item" href="#!">View</a>
									<a class="dropdown-item" href="#!">Export</a>
									<div class="dropdown-divider"></div>
									<a class="dropdown-item text-danger" href="#!">Remove</a>
								</div>
							</div>
						</div>
						<div class="d-flex">
							<div class="d-flex">
								<p id="industryCount" class="font-sans-serif lh-1 mb-1 fs-5 pe-2">{{ $data['industries'] }}</p>
								<div class="d-flex flex-column">
									<span class="me-1 text-success fas fa-caret-down text-danger"></span>
									<p class="fs-11 mb-0 text-nowrap">1423 vs 256 </p>
								</div>
							</div>
							<div class="echart-crm-statistics w-100 ms-2" data-echart-responsive="true" data-echarts='{"tooltip":{"trigger":"axis"},"xAxis":{"type":"category","data":["June 01","June 02","June 03","June 04","June 05","June 06","June 07"]},"series":[{"type":"line","data":[200,150,175,130,150,115,130,100],"color":"#00d27a","areaStyle":{"color":{"colorStops":[{"offset":0,"color":"#00d27a3A"},{"offset":1,"color":"#00d27a0A"}]}}}],"grid":{"bottom":"-10px"}}'></div>
						</div>
					</div>
					<div class="col-lg-4 pt-3 pt-lg-0 mt-2">
						<div class="d-flex flex-between-center mb-3">
							<div class="d-flex align-items-center">
								<div class="icon-item icon-item-sm bg-warning-subtle shadow-none me-2 bg-warning-subtle">
									<span class="fs-11 fas fa-users text-warning"></span>
								</div>
								<h6 class="mb-0">New Staffs</h6>
							</div>
							<div class="dropdown font-sans-serif btn-reveal-trigger">
								<button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-new-leads" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
									<span class="fas fa-ellipsis-h fs-11"></span>
								</button>
								<div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-new-leads">
									<a class="dropdown-item" href="#!">View</a>
									<a class="dropdown-item" href="#!">Export</a>
									<div class="dropdown-divider"></div>
									<a class="dropdown-item text-danger" href="#!">Remove</a>
								</div>
							</div>
						</div>
						<div class="d-flex">
							<div class="d-flex">
								<p id="staffCount" class="font-sans-serif lh-1 mb-1 fs-5 pe-2">{{ $data['staff'] }}</p>
								<div class="d-flex flex-column">
									<span class="me-1 text-warning fas fa-caret-down text-danger"></span>
									<p class="fs-11 mb-0 text-nowrap">1423 vs 256 </p>
								</div>
							</div>
							<div class="echart-crm-statistics w-100 ms-2" data-echart-responsive="true" data-echarts='{"tooltip":{"trigger":"axis"},"xAxis":{"type":"category","data":["June 01","June 02","June 03","June 04","June 05","June 06","June 07"]},"series":[{"type":"line","data":[200,150,175,130,150,115,130,100],"color":"#00d27a","areaStyle":{"color":{"colorStops":[{"offset":0,"color":"#00d27a3A"},{"offset":1,"color":"#00d27a0A"}]}}}],"grid":{"bottom":"-10px"}}'></div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="card">
			<div class="card-header d-flex flex-between-center ps-0 py-0 border-bottom">
				<ul class="nav nav-tabs border-0 flex-nowrap tab-active-caret" id="crm-revenue-chart-tab" role="tablist" data-tab-has-echarts="data-tab-has-echarts">
					<li class="nav-item" role="presentation">
						<a class="nav-link py-3 mb-0 active" id="crm-revenue-tab" data-bs-toggle="tab" href="#crm-revenue" role="tab" aria-controls="crm-revenue" aria-selected="true">Revenue</a>
					</li>
					<li class="nav-item" role="presentation">
						<a class="nav-link py-3 mb-0" id="crm-users-tab" data-bs-toggle="tab" href="#crm-users" role="tab" aria-controls="crm-users" aria-selected="false">Users</a>
					</li>
					<li class="nav-item" role="presentation">
						<a class="nav-link py-3 mb-0" id="crm-deals-tab" data-bs-toggle="tab" href="#crm-deals" role="tab" aria-controls="crm-deals" aria-selected="false">Deals</a>
					</li>
					<li class="nav-item" role="presentation">
						<a class="nav-link py-3 mb-0" id="crm-profit-tab" data-bs-toggle="tab" href="#crm-profit" role="tab" aria-controls="crm-profit" aria-selected="false">Profit</a>
					</li>
				</ul>
				<div class="dropdown font-sans-serif btn-reveal-trigger">
					<button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-session-by-country" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
						<span class="fas fa-ellipsis-h fs-11"></span>
					</button>
					<div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-session-by-country">
						<a class="dropdown-item" href="#!">View</a>
						<a class="dropdown-item" href="#!">Export</a>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item text-danger" href="#!">Remove</a>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="row g-1">
					<div class="col-xxl-3">
						<div class="row g-0 my-2">
							<div class="col-md-6 col-xxl-12">
								<div class="border-bottom-xxl border-200 mb-2">
									<h2 class="text-primary">$37,950</h2>
									<p class="fs-11 text-500 fw-semi-bold mb-0">
										<span class="fas fa-circle text-primary me-2"></span>Closed Amount
									</p>
									<p class="fs-11 text-500 fw-semi-bold">
										<span class="fas fa-circle text-warning me-2"></span>Revenue Goal
									</p>
								</div>
								<div class="form-check form-check-inline me-2">
									<input class="form-check-input" id="crmInbound" type="radio" name="bound" value="inbound" Checked="Checked" />
									<label class="form-check-label" for="crmInbound">Inbound</label>
								</div>
								<div class="form-check form-check-inline">
									<input class="form-check-input" id="outbound" type="radio" name="bound" value="outbound" />
									<label class="form-check-label" for="outbound">Outbound</label>
								</div>
							</div>
							<div class="col-md-6 col-xxl-12 py-2">
								<div class="row mx-0">
									<div class="col-6 border-end border-bottom py-3">
										<h5 class="fw-normal text-600">$4.2k</h5>
										<h6 class="text-500 mb-0">Email</h6>
									</div>
									<div class="col-6 border-bottom py-3">
										<h5 class="fw-normal text-600">$5.6k</h5>
										<h6 class="text-500 mb-0">Social</h6>
									</div>
									<div class="col-6 border-end py-3">
										<h5 class="fw-normal text-600">$6.7k</h5>
										<h6 class="text-500 mb-0">Call</h6>
									</div>
									<div class="col-6 py-3">
										<h5 class="fw-normal text-600">$2.3k</h5>
										<h6 class="text-500 mb-0">Other</h6>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xxl-9">
						<div class="tab-content">
							<!-- Find the JS file for the following chart at: src/js/charts/echarts/crm-revenue.js-->
							<!-- If you are not using gulp based workflow, you can find the transpiled code at: public/assets/js/theme.js-->
							<div class="tab-pane active" id="crm-revenue" role="tabpanel" aria-labelledby="crm-revenue-tab">
								<div class="echart-crm-revenue" data-echart-responsive="true" data-echart-tab="data-echart-tab" style="height:320px;"></div>
							</div>
							<div class="tab-pane" id="crm-users" role="tabpanel" aria-labelledby="crm-users-tab">
								<div class="echart-crm-users" data-echart-responsive="true" data-echart-tab="data-echart-tab" style="height:320px;"></div>
							</div>
							<div class="tab-pane" id="crm-deals" role="tabpanel" aria-labelledby="crm-deals-tab">
								<div class="echart-crm-deals" data-echart-responsive="true" data-echart-tab="data-echart-tab" style="height:320px;"></div>
							</div>
							<div class="tab-pane" id="crm-profit" role="tabpanel" aria-labelledby="crm-profit-tab">
								<div class="echart-crm-profit" data-echart-responsive="true" data-echart-tab="data-echart-tab" style="height:320px;"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-xxl-3">
		<div class="card">
			<div class="card-header d-flex flex-between-center py-2 border-bottom">
				<h6 class="mb-0">Most Leads</h6>
				<div class="dropdown font-sans-serif btn-reveal-trigger">
					<button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="dropdown-most-leads" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
						<span class="fas fa-ellipsis-h fs-11"></span>
					</button>
					<div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="dropdown-most-leads">
						<a class="dropdown-item" href="#!">View</a>
						<a class="dropdown-item" href="#!">Export</a>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item text-danger" href="#!">Remove</a>
					</div>
				</div>
			</div>
			<div class="card-body d-flex flex-column justify-content-between">
				<div class="row align-items-center">
					<div class="col-md-5 col-xxl-12 mb-xxl-1">
						<div class="position-relative">
							<!-- Find the JS file for the following chart at: src/js/charts/echarts/most-leads.js-->
							<!-- If you are not using gulp based workflow, you can find the transpiled code at: public/assets/js/theme.js-->
							<div class="echart-most-leads my-2" data-echart-responsive="true"></div>
							<div class="position-absolute top-50 start-50 translate-middle text-center">
								<p class="fs-10 mb-0 text-400 font-sans-serif fw-medium">Total</p>
								<p class="fs-6 mb-0 font-sans-serif fw-medium mt-n2">15.6k</p>
							</div>
						</div>
					</div>
					<div class="col-xxl-12 col-md-7">
						<hr class="mx-nx1 mb-0 d-md-none d-xxl-block" />
						<div class="d-flex flex-between-center border-bottom py-3 pt-md-0 pt-xxl-3">
							<div class="d-flex">
								<img class="me-2" src="{{ asset('assets/images/crm/email.svg')}} " width="16" height="16" alt="..." />
								<h6 class="text-700 mb-0">Email </h6>
							</div>
							<p class="fs-10 text-500 mb-0 fw-semi-bold">5200 vs 1052</p>
							<h6 class="text-700 mb-0">54%</h6>
						</div>
						<div class="d-flex flex-between-center border-bottom py-3">
							<div class="d-flex">
								<img class="me-2" src="{{ asset('assets/images/crm/social.svg')}} " width="16" height="16" alt="..." />
								<h6 class="text-700 mb-0">Social </h6>
							</div>
							<p class="fs-10 text-500 mb-0 fw-semi-bold">5623 vs 4929</p>
							<h6 class="text-700 mb-0">27%</h6>
						</div>
						<div class="d-flex flex-between-center border-bottom py-3">
							<div class="d-flex">
								<img class="me-2" src="{{ asset('assets/images/crm/call.svg')}} " width="16" height="16" alt="..." />
								<h6 class="text-700 mb-0">Call </h6>
							</div>
							<p class="fs-10 text-500 mb-0 fw-semi-bold">2535 vs 1486</p>
							<h6 class="text-700 mb-0">4%</h6>
						</div>
						<div class="d-flex flex-between-center border-bottom py-3 border-bottom-0 pb-0">
							<div class="d-flex">
								<img class="me-2" src="{{ asset('assets/images/crm/other.svg')}} " width="16" height="16" alt="..." />
								<h6 class="text-700 mb-0">Other </h6>
							</div>
							<p class="fs-10 text-500 mb-0 fw-semi-bold">256 vs 189</p>
							<h6 class="text-700 mb-0">13%</h6>
						</div>
					</div>
				</div>
			</div>
			<div class="card-footer bg-body-tertiary p-0">
				<a class="btn btn-sm btn-link d-block py-2" href="#!">View all <span class="fas fa-chevron-right ms-1 fs-11"></span>
				</a>
			</div>
		</div>
	</div>
	<div class="col-md-12 col-xxl-8">
		<div class="card h-100">
			<div class="card-header d-flex flex-between-center border-bottom border-200 py-2">
				<h6 class="mb-0">Deal Forecast</h6>
				<div class="dropdown font-sans-serif btn-reveal-trigger">
					<button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="crm-deal-forecast-bar" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
						<span class="fas fa-ellipsis-h fs-11"></span>
					</button>
					<div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="crm-deal-forecast-bar">
						<a class="dropdown-item" href="#!">View</a>
						<a class="dropdown-item" href="#!">Export</a>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item text-danger" href="#!">Remove</a>
					</div>
				</div>
			</div>
			<div class="card-body d-flex align-items-center">
				<div class="w-100">
					<h3 class="text-700 mb-6">$90,439</h3>
					<div class="progress-stacked overflow-visible rounded-5 font-sans-serif fw-medium mt-xxl-auto">
						<div class="progress fs-10 rounded-start-5" style="width: 50%; height: 20px;" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
							<div class="progress-bar overflow-visible bg-progress-gradient border-end border-100 border-2 rounded-end rounded-pill text-start">
								<span class="text-700 mt-n6">$47.8k</span>
							</div>
						</div>
						<div class="progress fs-10" style="width: 20%; height: 20px;" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100">
							<div class="progress-bar overflow-visible bg-primary-subtle border-end border-100 border-2 text-start">
								<span class="text-700 mt-n6">$20.2k</span>
							</div>
						</div>
						<div class="progress fs-10" style="width: 15%; height: 20px;" role="progressbar" aria-valuenow="15" aria-valuemin="0" aria-valuemax="100">
							<div class="progress-bar overflow-visible bg-info-subtle border-end border-100 border-2 text-start">
								<span class="text-700 mt-n6">$18k</span>
							</div>
						</div>
						<div class="progress fs-10 rounded-end-5" style="width: 15%; height: 20px;" role="progressbar" aria-valuenow="15" aria-valuemin="15" aria-valuemax="100">
							<div class="progress-bar overflow-visible bg-info rounded-start rounded-pill text-start">
								<span class="text-700 mt-n6">$16k</span>
							</div>
						</div>
					</div>
					<div class="row fs-10 fw-semi-bold text-500 mt-3 g-0 mt-3 mt-xxl-4">
						<div class="col-auto d-flex align-items-center pe-3">
							<span class="dot bg-primary"></span>
							<span>Closed won</span>
							<span class="d-none d-md-inline-block d-lg-none d-xxl-inline-block">(100%)</span>
						</div>
						<div class="col-auto d-flex align-items-center pe-3">
							<span class="dot bg-primary-subtle"></span>
							<span>Contact sent</span>
							<span class="d-none d-md-inline-block d-lg-none d-xxl-inline-block">(5%)</span>
						</div>
						<div class="col-auto d-flex align-items-center pe-3">
							<span class="dot bg-info-subtle"></span>
							<span>Pending</span>
							<span class="d-none d-md-inline-block d-lg-none d-xxl-inline-block">(5%)</span>
						</div>
						<div class="col-auto d-flex align-items-center">
							<span class="dot bg-info"></span>
							<span>Qualified</span>
							<span class="d-none d-md-inline-block d-lg-none d-xxl-inline-block">(20%)</span>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-xxl-4">
		<div class="card h-100">
			<div class="card-header d-flex flex-between-center border-bottom py-2">
				<h6 class="mb-0">Deal Storage Funnel</h6>
				<a class="btn btn-link btn-sm px-0 shadow-none" href="#!">View Details <span class="fas fa-chevron-right ms-1 fs-11"></span>
				</a>
			</div>
			<div class="card-body">
				<div class="row rtl-row-reverse g-1">
					<div class="col">
						<div class="d-flex flex-between-center rtl-row-reverse">
							<h6 class="fs-11 text-500">Deal Stage</h6>
							<h6 class="fs-11 text-500">Count of Deals</h6>
						</div>
					</div>
					<div class="col-auto">
						<h6 class="fs-11 text-500">Conversion </h6>
					</div>
				</div>
				<!-- Find the JS file for the following chart at: src/js/charts/echarts/deal-storage-funnel.js-->
				<!-- If you are not using gulp based workflow, you can find the transpiled code at: public/assets/js/theme.js-->
				<div class="echart-deal-storage-funnel" data-echart-responsive="true" data-options='{"data":[7,10,13,19,19],"dataAxis1":["Processing","Contact won","Contact Sent","Qualified to Buy","Created"],"dataAxis2":["50%","70%","76%","68%","99%"]}'></div>
			</div>
		</div>
	</div>
	<div class="col-xxl-6">
		<div class="card h-100">
			<div class="card-header d-flex flex-between-center py-2">
				<h6 class="mb-0">Deal Closed vs Goal</h6>
				<div class="dropdown font-sans-serif btn-reveal-trigger">
					<button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="crm-closed-vs-goal" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
						<span class="fas fa-ellipsis-h fs-11"></span>
					</button>
					<div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="crm-closed-vs-goal">
						<a class="dropdown-item" href="#!">View</a>
						<a class="dropdown-item" href="#!">Export</a>
						<div class="dropdown-divider"></div>
						<a class="dropdown-item text-danger" href="#!">Remove</a>
					</div>
				</div>
			</div>
			<div class="card-body">
				<!-- Find the JS file for the following chart at: src/js/charts/echarts/closed-vs-goal.js-->
				<!-- If you are not using gulp based workflow, you can find the transpiled code at: public/assets/js/theme.js-->
				<div class="echart-closed-vs-goal" data-echart-responsive="true"></div>
			</div>
		</div>
	</div>
	<div class="col-xxl-6">
		<div class="card overflow-hidden">
			<div class="card-header">
				<h6 class="mb-0">Deal Forecast by Owner</h6>
			</div>
			<div class="card-body p-0">
				<div class="table-responsive scrollbar">
					<table class="table mb-0 fs-10 border-200 table-borderless">
						<thead class="bg-200">
							<tr>
								<th class="text-800 text-nowrap">Owner</th>
								<th class="text-800 text-center text-nowrap">Qualified to buy</th>
								<th class="text-800 text-center text-nowrap">Appointment </th>
								<th class="text-800 text-end text-nowrap">Contact sent</th>
								<th class="text-800 pe-x1 text-end text-nowrap">Closed won</th>
							</tr>
						</thead>
						<tbody>
							<tr class="border-bottom border-200">
								<td class="align-middle font-sans-serif fw-medium text-nowrap">
									<a href="../app/e-commerce/customer-details.html">John oliver</a>
								</td>
								<td class="align-middle text-center">1000</td>
								<td class="align-middle text-center">$2600</td>
								<td class="align-middle text-center">$3523</td>
								<td class="align-middle text-end">$1311</td>
							</tr>
							<tr class="border-bottom border-200">
								<td class="align-middle font-sans-serif fw-medium text-nowrap">
									<a href="../app/e-commerce/customer-details.html">Sean Paul</a>
								</td>
								<td class="align-middle text-center">1500</td>
								<td class="align-middle text-center">$1600</td>
								<td class="align-middle text-center">$3523</td>
								<td class="align-middle text-end">$2311</td>
							</tr>
							<tr class="border-bottom border-200">
								<td class="align-middle font-sans-serif fw-medium text-nowrap">
									<a href="../app/e-commerce/customer-details.html">Brad Shaw</a>
								</td>
								<td class="align-middle text-center">1400</td>
								<td class="align-middle text-center">$2200</td>
								<td class="align-middle text-center">$3523</td>
								<td class="align-middle text-end">$3311</td>
							</tr>
							<tr>
								<td class="align-middle font-sans-serif fw-medium text-nowrap">
									<a href="../app/e-commerce/customer-details.html">Max Payne</a>
								</td>
								<td class="align-middle text-center">6600</td>
								<td class="align-middle text-center">$2220</td>
								<td class="align-middle text-center">$3523</td>
								<td class="align-middle text-end">$1511</td>
							</tr>
						</tbody>
						<tfoot class="bg-body-tertiary">
							<tr class="fw-bold">
								<td class="text-700">Total</td>
								<td class="text-700 text-center">$6359</td>
								<td class="text-700 text-center"> $8151</td>
								<td class="text-700 text-center"> $9174</td>
								<td class="text-700 pe-x1 text-end"> $12587</td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="row mb-3 g-3">
	<div class="col-lg-7">
		<div class="card" id="CrmLocationBySessionTable" data-list='{"valueNames":["country","sessions","users"],"page":3,"pagination":true}'>
			<div class="card-header d-flex flex-between-center bg-body-tertiary py-2">
				<h6 class="mb-0">Location By Session</h6>
				<div class="d-flex">
					<div class="btn-reveal-trigger">
						<button class="btn btn-link btn-reveal btn-sm location-by-session-map-reset" type="button">
							<span class="fas fa-sync-alt fs-10"></span>
						</button>
					</div>
					<div class="dropdown font-sans-serif btn-reveal-trigger">
						<button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="crm-location-by-session" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
							<span class="fas fa-ellipsis-h fs-11"></span>
						</button>
						<div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="crm-location-by-session">
							<a class="dropdown-item" href="#!">View</a>
							<a class="dropdown-item" href="#!">Export</a>
							<div class="dropdown-divider"></div>
							<a class="dropdown-item text-danger" href="#!">Remove</a>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body pb-0 position-relative">
				<!-- Find the JS file for the following chart at: src/js/charts/echarts/location-by-session-crm.js-->
				<!-- If you are not using gulp based workflow, you can find the transpiled code at: public/assets/js/theme.js-->
				<div class="echart-location-by-session-map" data-echart-responsive="true" style="height:302px;"></div>
				<div class="position-absolute top-0 border mt-3 border-200 rounded-3 bg-body-tertiary">
					<button class="btn btn-link btn-sm bg-100 rounded-bottom-0 px-2 location-by-session-map-zoom text-700" type="button">
						<span class="fas fa-plus fs-10"></span>
					</button>
					<hr class="text-200 m-0" />
					<button class="btn btn-link btn-sm bg-100 rounded-top-0 px-2 location-by-session-map-zoomOut text-700" type="button">
						<span class="fas fa-minus fs-10"></span>
					</button>
				</div>
				<div class="table-responsive scrollbar mx-nx1 mt-3">
					<table class="table fs-10 mb-0">
						<thead class="bg-200">
							<tr>
								<th class="text-800 sort" data-sort="country">Country</th>
								<th class="text-800 sort" data-sort="sessions">Sessions</th>
								<th class="text-800 sort" data-sort="users">Users</th>
								<th class="text-800 sort text-end" style="width: 9.625rem;">Percentage</th>
							</tr>
						</thead>
						<tbody class="list" id="table-crm-location-session">
							<tr>
								<td class="align-middle py-3">
									<a href="#!">
										<div class="d-flex align-items-center">
											<img src="{{ asset('assets/images/crm/india.png')}}" alt="" />
											<p class="mb-0 ps-3 country text-700">India</p>
										</div>
									</a>
								</td>
								<td class="align-middle fw-semi-bold sessions">268,663</td>
								<td class="users align-middle">325,633</td>
								<td class="align-middle pe-x1">
									<div class="d-flex align-items-center justify-content-end">
										<p class="mb-0 me-2">89%</p>
										<div class="progress rounded-3 bg-200" style="height: 0.3125rem;width:3.8rem" role="progressbar" aria-valuenow="89" aria-valuemin="0" aria-valuemax="100">
											<div class="progress-bar bg-primary rounded-pill" style="width: 89%;"></div>
										</div>
									</div>
								</td>
							</tr>
							<tr>
								<td class="align-middle py-3">
									<a href="#!">
										<div class="d-flex align-items-center">
											<img src="{{ asset('assets/images/crm/uae.png')}}" alt="" />
											<p class="mb-0 ps-3 country text-700">UAE</p>
										</div>
									</a>
								</td>
								<td class="align-middle fw-semi-bold sessions">250,663</td>
								<td class="users align-middle">525,633</td>
								<td class="align-middle pe-x1">
									<div class="d-flex align-items-center justify-content-end">
										<p class="mb-0 me-2">62%</p>
										<div class="progress rounded-3 bg-200" style="height: 0.3125rem;width:3.8rem" role="progressbar" aria-valuenow="62" aria-valuemin="0" aria-valuemax="100">
											<div class="progress-bar bg-primary rounded-pill" style="width: 62%;"></div>
										</div>
									</div>
								</td>
							</tr>
							<tr>
								<td class="align-middle py-3">
									<a href="#!">
										<div class="d-flex align-items-center">
											<img src="{{ asset('assets/images/crm/nepal.png')}}" alt="" />
											<p class="mb-0 ps-3 country text-700">Nepal</p>
										</div>
									</a>
								</td>
								<td class="align-middle fw-semi-bold sessions">268,663</td>
								<td class="users align-middle">325,633</td>
								<td class="align-middle pe-x1">
									<div class="d-flex align-items-center justify-content-end">
										<p class="mb-0 me-2">50%</p>
										<div class="progress rounded-3 bg-200" style="height: 0.3125rem;width:3.8rem" role="progressbar" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
											<div class="progress-bar bg-primary rounded-pill" style="width: 50%;"></div>
										</div>
									</div>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="card-footer text-end p-0">
				<div class="pagination d-none"></div>
				<p class="mb-0 fs-10 px-x1">
					<span class="d-none d-sm-inline-block me-2" data-list-info="data-list-info"></span>
					<span class="d-none d-sm-inline-block me-2">&mdash; </span>
					<a class="btn btn-link btn-sm py-2 px-0" href="#!">View all <span class="fas fa-angle-right ms-1"></span>
					</a>
				</p>
			</div>
		</div>
	</div>
	<div class="col-lg-5">
		<div class="row g-3">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h6 class="mb-0">Average Call Duration <span class="ms-1 text-400" data-bs-toggle="tooltip" data-bs-placement="top" title="Average call duration based of last 50 calls">
								<span class="far fa-question-circle" data-fa-transform="shrink-1"></span>
							</span>
						</h6>
					</div>
					<div class="card-body">
						<div class="row g-3">
							<div class="col">
								<h4 class="text-primary fw-normal">10m:8s</h4>
								<p class="fs-11 fw-semi-bold text-500 mb-0">Based on 50 calls</p>
							</div>
							<div class="col-auto text-end">
								<div class="echart-call-duration" data-echart-responsive="true" data-echarts='{"series":[{"type":"line","data":[8,15,12,14,18,12,12,25,13,12,10,13,35],"color":"#f5803e","areaStyle":{"color":{"colorStops":[{"offset":0,"color":"#f5803e3A"},{"offset":1,"color":"#f5803e0A"}]}}}],"grid":{"bottom":"-10px","right":"0px"}}'></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-12">
				<div class="card h-100">
					<div class="card-header d-flex flex-between-center border-bottom border-200 py-2">
						<h6 class="mb-0">Lead Conversion</h6>
						<div class="dropdown font-sans-serif btn-reveal-trigger">
							<button class="btn btn-link text-600 btn-sm dropdown-toggle dropdown-caret-none btn-reveal" type="button" id="crm-lead-conversion" data-bs-toggle="dropdown" data-boundary="viewport" aria-haspopup="true" aria-expanded="false">
								<span class="fas fa-ellipsis-h fs-11"></span>
							</button>
							<div class="dropdown-menu dropdown-menu-end border py-2" aria-labelledby="crm-lead-conversion">
								<a class="dropdown-item" href="#!">View</a>
								<a class="dropdown-item" href="#!">Export</a>
								<div class="dropdown-divider"></div>
								<a class="dropdown-item text-danger" href="#!">Remove</a>
							</div>
						</div>
					</div>
					<div class="card-body pt-0">
						<div class="d-flex bg-100 py-2 mb-3 justify-content-center mx-nx1 fs-10 border-bottom border-200">
							<p class="text-600 mb-0 border-end border-200 px-x1 d-flex align-items-center">Current Rete: <span class="fs-sm-8 font-sans-serif ms-2 text-700"> 4.5%</span>
								<span class="fas fa-caret-up ms-2 ms-xxl-3 fs-10 text-success"></span>
							</p>
							<p class="text-600 mb-0 px-x1">Target Rete: <span class="fs-sm-8 font-sans-serif ms-2 text-700"> 6%</span>
							</p>
						</div>
						<!-- Find the JS file for the following chart at: src/js/charts/echarts/lead-conversion.js-->
						<!-- If you are not using gulp based workflow, you can find the transpiled code at: public/assets/js/theme.js-->
						<div class="echart-lead-conversion" data-echart-responsive="true"></div>
					</div>
					<div class="card-footer bg-body-tertiary p-0">
						<a class="btn btn-sm btn-link d-block py-2" href="#!">View Details <span class="fas fa-chevron-right ms-1 fs-11"></span>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
@push('styles')
    <!-- Falcon theme core CSS (assumes you have it in your layout) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endpush
@push('scripts')
 <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// document.getElementById('dashboardFilter').addEventListener('change', function() {
//     const filter = this.value;

//     fetch(`/dashboard/data?filter=${filter}`)
//         .then(res => res.json())
//         .then(data => {
//             document.getElementById('leadCount').textContent = data.leads;
//             document.getElementById('clientCount').textContent = data.clients;
//             document.getElementById('customerCount').textContent = data.customers;
//             document.getElementById('industryCount').textContent = data.industries;
//             document.getElementById('staffCount').textContent = data.staff;
//         })
//         .catch(err => console.error('Error fetching data:', err));
// });
  $(function() {
$('#dashboardFilter').on('change', function () {
    let filter = $(this).val();

    $.ajax({
        url: "{{ route('dashboard.data') }}", // ही route आपण define करू
        type: "GET",
        data: { filter: filter },
        success: function (response) {
            // DOM मधले count update कर
            $('#customerCount').text(response.customers);
            $('#clientCount').text(response.clients);
            $('#leadCount').text(response.leads);
            $('#industryCount').text(response.industries);
            $('#staffCount').text(response.staff);
        },
        error: function (xhr) {
            console.error(xhr.responseText);
        }
    });
});
});

</script>
@endpush