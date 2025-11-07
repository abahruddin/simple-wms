<template>
    <header id="page-topbar">
        <div class="navbar-header d-flex justify-content-between align-items-center">
            <div class="d-flex">
                <div class="navbar-brand-box">
                    <a href="#" class="logo logo-light d-flex align-items-center">
                    <span class="logo-txt">WMS APP</span>
                    </a>
                </div>
            </div>

            <div class="dropdown">
                <button class="btn header-item bg-light-subtle border-start border-end dropdown-toggle" id="userMenu" data-bs-toggle="dropdown">
                    <span class="d-none d-xl-inline-block ms-1 fw-medium">Administrator</span>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="/logout"><i class="mdi mdi-logout me-1"></i> Logout</a>
                </div>
            </div>
        </div>
    </header>
</template>
