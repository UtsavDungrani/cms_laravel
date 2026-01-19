<div class="sidebar" style="background: white; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden;">
    <div class="user-panel" style="padding: 20px; text-align: center; border-bottom: 1px solid #eee;">
        <div style="font-size: 50px; color: var(--primary-color);">
            <i class="fa fa-user-circle"></i>
        </div>
        <h4 style="margin-top: 10px; font-weight: 600;">{{ Auth::user()->fullName }}</h4>
        <p class="text-muted">{{ Auth::user()->userEmail }}</p>
    </div>
    <ul class="nav nav-pills nav-stacked" style="display: flex; flex-direction: column; padding: 0; margin: 0; list-style: none;">
        <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="{{ route('dashboard') }}" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;">
                <i class="fa fa-tachometer-alt" style="width: 20px; text-align: center; margin-right: 10px; color: var(--primary-color);"></i> Dashboard
            </a>
        </li>
        <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="{{ route('user.complaint.create') }}" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;">
                <i class="fa fa-plus-square" style="width: 20px; text-align: center; margin-right: 10px; color: var(--warning-color);"></i> Lodge Complaint
            </a>
        </li>
        <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="{{ route('user.complaint.index') }}" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;">
                <i class="fa fa-history" style="width: 20px; text-align: center; margin-right: 10px; color: var(--info-color);"></i> Complaint History
            </a>
        </li>
        <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="{{ route('user.profile') }}" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;">
                <i class="fa fa-user" style="width: 20px; text-align: center; margin-right: 10px; color: var(--success-color);"></i> Profile
            </a>
        </li>
        <li style="border-bottom: 1px solid #f1f5f9;">
            <a href="{{ route('user.change.password') }}" style="display: block; padding: 15px 20px; color: #334155; text-decoration: none; font-weight: 500;">
                <i class="fa fa-key" style="width: 20px; text-align: center; margin-right: 10px; color: var(--danger-color);"></i> Change Password
            </a>
        </li>
        
        <li style="border-bottom: 1px solid #f1f5f9;">
             <form action="{{ route('logout') }}" method="POST" id="logout-form-sidebar" style="display: none;">@csrf</form>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();" style="display: block; padding: 15px 20px; color: #ef4444; text-decoration: none; font-weight: 500;">
                <i class="fa fa-sign-out-alt" style="width: 20px; text-align: center; margin-right: 10px;"></i> Logout
            </a>
        </li>
    </ul>
</div>
