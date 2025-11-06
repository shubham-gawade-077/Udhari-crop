<li class="nav-item">
	<div class="row navbar-vertical-label-wrapper mt-3 mb-2">
		<div class="col-auto navbar-vertical-label">Sidebar</div>
		<div class="col ps-0">
			<hr class="mb-0 navbar-vertical-divider" />
		</div>
	</div>
	<a class="nav-link" href="{{route('dashboard')}}" role="button">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-chart-pie"></span>
			</span>
			<span class="nav-link-text ps-1">Dashboard</span>
		</div>
	</a>
	<a class="nav-link" href="{{route('staff.index')}}" role="button">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-users"></span>
			</span>
			<span class="nav-link-text ps-1">Staff Management</span>
		</div>
	</a>
	<a class="nav-link" href="{{route('role.index')}}" role="button">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-user-shield"></span>
			</span>
			<span class="nav-link-text ps-1">Role Management</span>
		</div>
	</a>
	<a class="nav-link" href="{{route('customer.index')}}" role="button">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-user-tie"></span>
			</span>
			<span class="nav-link-text ps-1">Client Management</span>
		</div>
	</a>
	<a class="nav-link" href="{{route('industry.index')}}" role="button">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-industry"></span>
			</span>
			<span class="nav-link-text ps-1">Industry Management</span>
		</div>
	</a>
	<a class="nav-link dropdown-indicator" href="#support-desk" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="support-desk">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-ticket-alt"></span>
			</span>
			<span class="nav-link-text ps-1">Followup desk</span>
		</div>
	</a>
	<ul class="nav collapse" id="support-desk">
		<li class="nav-item">
			<a class="nav-link" href="{{route('lead-source.index')}}">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Lead Source</span>
				</div>
			</a>
			<!-- more inner pages-->
		</li>
		<li class="nav-item">
			<a class="nav-link active" href="{{route('follow-type.index')}}">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Follow Up Type</span>
				</div>
			</a>
			<!-- more inner pages-->
		</li>
		<li class="nav-item">
			<a class="nav-link" href="{{route('follow-status.index')}}">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Follow Up Status</span>
				</div>
			</a>
			<!-- more inner pages-->
		</li>
		<li class="nav-item">
			<a class="nav-link" href="{{route('lead.index')}}">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Leads</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="{{route('followup.index')}}">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Follow Up</span>
				</div>
			</a>
		</li>
	</ul>
	<a class="nav-link" href="{{route('agency.index')}}" role="button">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-building"></span>
			</span>
			<span class="nav-link-text ps-1">Agency Management</span>
		</div>
	</a>
	<a class="nav-link" href="{{route('subcustomer.index')}}" role="button">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-user-tie"></span>
			</span>
			<span class="nav-link-text ps-1">Customer Management</span>
		</div>
	</a>
	<a class="nav-link" href="{{route('ActivityLog.index')}}" role="button">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-clipboard-list"></span>
			</span>
			<span class="nav-link-text ps-1">Activity Log</span>
		</div>
	</a>
	<!-- <a class="nav-link dropdown-indicator" href="#email" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="email">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-envelope-open"></span>
			</span>
			<span class="nav-link-text ps-1">Email</span>
		</div>
	</a>
	<ul class="nav collapse" id="email">
		<li class="nav-item">
			<a class="nav-link" href="../app/email/inbox.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Inbox</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/email/email-detail.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Email detail</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/email/compose.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Compose</span>
				</div>
			</a>
		</li>
	</ul>
	<a class="nav-link dropdown-indicator" href="#events" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="events">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-calendar-day"></span>
			</span>
			<span class="nav-link-text ps-1">Events</span>
		</div>
	</a>
	<ul class="nav collapse" id="events">
		<li class="nav-item">
			<a class="nav-link" href="../app/events/create-an-event.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Create an event</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/events/event-detail.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Event detail</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/events/event-list.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Event list</span>
				</div>
			</a>
		</li>
	</ul>
	<a class="nav-link dropdown-indicator" href="#e-commerce" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="e-commerce">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-shopping-cart"></span>
			</span>
			<span class="nav-link-text ps-1">E commerce</span>
		</div>
	</a>
	<ul class="nav collapse" id="e-commerce">
		<li class="nav-item">
			<a class="nav-link dropdown-indicator" href="#product" data-bs-toggle="collapse" aria-expanded="false" aria-controls="e-commerce">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Product</span>
				</div>
			</a>
			<ul class="nav collapse" id="product">
				<li class="nav-item">
					<a class="nav-link" href="../app/e-commerce/product/product-list.html">
						<div class="d-flex align-items-center">
							<span class="nav-link-text ps-1">Product list</span>
						</div>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="../app/e-commerce/product/product-grid.html">
						<div class="d-flex align-items-center">
							<span class="nav-link-text ps-1">Product grid</span>
						</div>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="../app/e-commerce/product/product-details.html">
						<div class="d-flex align-items-center">
							<span class="nav-link-text ps-1">Product details</span>
						</div>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="../app/e-commerce/product/add-product.html">
						<div class="d-flex align-items-center">
							<span class="nav-link-text ps-1">Add product</span>
						</div>
					</a>
				</li>
			</ul>
		</li>
		<li class="nav-item">
			<a class="nav-link dropdown-indicator" href="#orders" data-bs-toggle="collapse" aria-expanded="false" aria-controls="e-commerce">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Orders</span>
				</div>
			</a>
			<ul class="nav collapse" id="orders">
				<li class="nav-item">
					<a class="nav-link" href="../app/e-commerce/orders/order-list.html">
						<div class="d-flex align-items-center">
							<span class="nav-link-text ps-1">Order list</span>
						</div>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="../app/e-commerce/orders/order-details.html">
						<div class="d-flex align-items-center">
							<span class="nav-link-text ps-1">Order details</span>
						</div>
					</a>
				</li>
			</ul>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/e-commerce/customers.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Clients</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/e-commerce/customer-details.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Client details</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/e-commerce/shopping-cart.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Shopping cart</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/e-commerce/checkout.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Checkout</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/e-commerce/billing.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Billing</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/e-commerce/invoice.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Invoice</span>
				</div>
			</a>
		</li>
	</ul>
	<a class="nav-link dropdown-indicator" href="#e-learning" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="e-learning">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-graduation-cap"></span>
			</span>
			<span class="nav-link-text ps-1">E learning</span>
			<span class="badge rounded-pill ms-2 badge-subtle-success">New</span>
		</div>
	</a>
	<ul class="nav collapse" id="e-learning">
		<li class="nav-item">
			<a class="nav-link dropdown-indicator" href="#course" data-bs-toggle="collapse" aria-expanded="false" aria-controls="e-learning">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Course</span>
				</div>
			</a>
			<ul class="nav collapse" id="course">
				<li class="nav-item">
					<a class="nav-link" href="../app/e-learning/course/course-list.html">
						<div class="d-flex align-items-center">
							<span class="nav-link-text ps-1">Course list</span>
						</div>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="../app/e-learning/course/course-grid.html">
						<div class="d-flex align-items-center">
							<span class="nav-link-text ps-1">Course grid</span>
						</div>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="../app/e-learning/course/course-details.html">
						<div class="d-flex align-items-center">
							<span class="nav-link-text ps-1">Course details</span>
						</div>
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="../app/e-learning/course/create-a-course.html">
						<div class="d-flex align-items-center">
							<span class="nav-link-text ps-1">Create a course</span>
						</div>
					</a>
				</li>
			</ul>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/e-learning/student-overview.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Student overview</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/e-learning/trainer-profile.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Trainer profile</span>
				</div>
			</a>
		</li>
	</ul>
	<a class="nav-link" href="../app/kanban.html" role="button">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fab fa-trello"></span>
			</span>
			<span class="nav-link-text ps-1">Kanban</span>
		</div>
	</a>
	<a class="nav-link dropdown-indicator" href="#social" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="social">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-share-alt"></span>
			</span>
			<span class="nav-link-text ps-1">Social</span>
		</div>
	</a>
	<ul class="nav collapse" id="social">
		<li class="nav-item">
			<a class="nav-link" href="../app/social/feed.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Feed</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/social/activity-log.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Activity log</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/social/notifications.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Notifications</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/social/followers.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Followers</span>
				</div>
			</a>
		</li>
	</ul>
	<a class="nav-link dropdown-indicator" href="#support-desk" role="button" data-bs-toggle="collapse" aria-expanded="false" aria-controls="support-desk">
		<div class="d-flex align-items-center">
			<span class="nav-link-icon">
				<span class="fas fa-ticket-alt"></span>
			</span>
			<span class="nav-link-text ps-1">Support desk</span>
		</div>
	</a>
	<ul class="nav collapse" id="support-desk">
		<li class="nav-item">
			<a class="nav-link" href="../app/support-desk/table-view.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Table view</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/support-desk/card-view.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Card view</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/support-desk/contacts.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Contacts</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/support-desk/contact-details.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Contact details</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/support-desk/tickets-preview.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Tickets preview</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/support-desk/quick-links.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Quick links</span>
				</div>
			</a>
		</li>
		<li class="nav-item">
			<a class="nav-link" href="../app/support-desk/reports.html">
				<div class="d-flex align-items-center">
					<span class="nav-link-text ps-1">Reports</span>
				</div>
			</a>
		</li>
	</ul> -->
</li>
