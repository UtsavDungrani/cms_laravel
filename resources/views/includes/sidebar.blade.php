<div class="sidebar" style="background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden;">
    <ul class="nav nav-pills nav-stacked" style="display: flex; flex-direction: column; padding: 0; margin: 0; list-style: none;">
        <li style="padding: 15px;">
            <form action="{{ route('admin.complaint.search') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search Complaint..." required>
                    <span class="input-group-btn">
                        <button class="btn btn-default" type="submit" style="background: var(--primary-color); color: white; border: none;">
                            <i class="fa fa-search"></i>
                        </button>
                    </span>
                </div>
            </form>
        </li>
        <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="{{ route('admin.dashboard') }}" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;">
                <i class="fa fa-tachometer-alt" style="width: 20px; text-align: center; margin-right: 10px; color: var(--primary-color);"></i> Dashboard
            </a>
        </li>
        <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="#" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;" data-toggle="collapse" data-target="#complaints-menu">
                <i class="fa fa-tasks" style="width: 20px; text-align: center; margin-right: 10px; color: var(--danger-color);"></i> Manage Complaints <i class="fa fa-chevron-down" style="float: right; margin-top: 4px;"></i>
            </a>
            <ul id="complaints-menu" class="collapse" style="list-style: none; padding: 0; background: #f8fafc;">
                 <li style="border-bottom: 1px solid #eee;">
                    <a href="{{ route('admin.complaint.notprocessed') }}" style="display: block; padding: 10px 20px 10px 50px; color: #555; text-decoration: none;">
                        <i class="fa fa-exclamation-circle text-danger"></i> Not Processed
                    </a>
                </li>
                <li style="border-bottom: 1px solid #eee;">
                    <a href="{{ route('admin.complaint.inprocess') }}" style="display: block; padding: 10px 20px 10px 50px; color: #555; text-decoration: none;">
                        <i class="fa fa-spinner text-warning"></i> In Process
                    </a>
                </li>
                 <li style="border-bottom: 1px solid #eee;">
                    <a href="{{ route('admin.complaint.closed') }}" style="display: block; padding: 10px 20px 10px 50px; color: #555; text-decoration: none;">
                        <i class="fa fa-check-circle text-success"></i> Closed
                    </a>
                </li>
            </ul>
        </li>
        <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="#" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;" data-toggle="collapse" data-target="#category-menu">
                <i class="fa fa-folder" style="width: 20px; text-align: center; margin-right: 10px; color: var(--warning-color);"></i> Manage Category <i class="fa fa-chevron-down" style="float: right; margin-top: 4px;"></i>
            </a>
            <ul id="category-menu" class="collapse" style="list-style: none; padding: 0; background: #f8fafc;">
                 <li style="border-bottom: 1px solid #eee;">
                    <a href="{{ route('admin.category.index') }}" style="display: block; padding: 10px 20px 10px 50px; color: #555; text-decoration: none;">
                        <i class="fa fa-folder-open text-warning"></i> Category
                    </a>
                </li>
                <li style="border-bottom: 1px solid #eee;">
                    <a href="{{ route('admin.subcategory.index') }}" style="display: block; padding: 10px 20px 10px 50px; color: #555; text-decoration: none;">
                        <i class="fa fa-list-alt text-success"></i> Subcategory
                    </a>
                </li>
            </ul>
        </li>
        <!-- Placeholder for future links -->
        <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="#" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;" data-toggle="collapse" data-target="#location-menu">
                <i class="fa fa-map-marker-alt" style="width: 20px; text-align: center; margin-right: 10px; color: var(--gray-600);"></i> Manage Location <i class="fa fa-chevron-down" style="float: right; margin-top: 4px;"></i>
            </a>
            <ul id="location-menu" class="collapse" style="list-style: none; padding: 0; background: #f8fafc;">
                 <li style="border-bottom: 1px solid #eee;">
                    <a href="{{ route('admin.state.index') }}" style="display: block; padding: 10px 20px 10px 50px; color: #555; text-decoration: none;">
                        <i class="fa fa-map-marker-alt text-muted"></i> State
                    </a>
                </li>
                <li style="border-bottom: 1px solid #eee;">
                    <a href="{{ route('admin.city.index') }}" style="display: block; padding: 10px 20px 10px 50px; color: #555; text-decoration: none;">
                        <i class="fa fa-map-marked-alt text-info"></i> City
                    </a>
                </li>
                <li style="border-bottom: 1px solid #eee;">
                    <a href="{{ route('admin.area.index') }}" style="display: block; padding: 10px 20px 10px 50px; color: #555; text-decoration: none;">
                        <i class="fa fa-map-pin text-danger"></i> Area
                    </a>
                </li>
            </ul>
        </li>
         <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="{{ route('admin.users.index') }}" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;">
                <i class="fa fa-users" style="width: 20px; text-align: center; margin-right: 10px; color: var(--info-color);"></i> Manage Users
            </a>
        </li>
        <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="{{ route('admin.userlog.index') }}" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;">
                <i class="fa fa-history" style="width: 20px; text-align: center; margin-right: 10px; color: var(--gray-500);"></i> User Login Log
            </a>
        </li>
        <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="{{ route('admin.change.password') }}" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;">
                <i class="fa fa-key" style="width: 20px; text-align: center; margin-right: 10px; color: var(--warning-color);"></i> Change Password
            </a>
        </li>
    </ul>
</div>
