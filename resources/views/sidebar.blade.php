<?php

use Illuminate\Support\Facades\Auth; ?>
<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
  <title><?php echo $tab_title ?></title>
  <!-- [Meta] -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Able Pro is trending dashboard template made using Bootstrap 5 design framework. Able Pro is available in Bootstrap, React, CodeIgniter, Angular,  and .net Technologies.">
  <meta name="keywords" content="Bootstrap admin template, Dashboard UI Kit, Dashboard Template, Backend Panel, react dashboard, angular dashboard">
  <meta name="author" content="Phoenixcoded">
  <meta name="csrf-token" content="<?= csrf_token() ?>">

  <!-- [Favicon] icon -->
  <link rel="icon" href="{{asset('assets/images/favicon.svg')}}" type="image/x-icon">
  <!-- [Font] Family -->
  <link rel="stylesheet" href="{{asset('assets/fonts/inter/inter.css')}}" id="main-font-link" />
  <!-- [Tabler Icons] https://tablericons.com -->
  <link rel="stylesheet" href="{{asset('assets/fonts/tabler-icons.min.css')}}" />
  <!-- [Feather Icons] https://feathericons.com -->
  <link rel="stylesheet" href="{{asset('assets/fonts/feather.css')}}" />
  <!-- [Font Awesome Icons] https://fontawesome.com/icons -->
  <link rel="stylesheet" href="{{asset('assets/fonts/fontawesome.css')}}" />
  <!-- [Material Icons] https://fonts.google.com/icons -->
  <link rel="stylesheet" href="{{asset('assets/fonts/material.css')}}" />
  <!-- [Template CSS Files] -->
  <link rel="stylesheet" href="{{asset('assets/css/style.css')}}" id="main-style-link" />
  <link rel="stylesheet" href="{{asset('assets/css/style-preset.css')}}" />
  <link rel="stylesheet" href="{{asset('assets/css/general.css')}}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-direction="ltr" data-pc-theme_contrast="" data-pc-theme="light">
  <!-- [ Pre-loader ] start -->
  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>
  <!-- [ Pre-loader ] End -->
  <!-- [ Sidebar Menu ] start -->
  <nav class="pc-sidebar">
    <div class="navbar-wrapper">
      <div class="m-header">
        <a href="#" class="b-brand text-primary">
          <!-- ========   Change your logo from here   ============ -->
          <img src="{{asset('assets/images/logo-dark.svg')}}" />
          <span class="badge bg-light-success rounded-pill ms-2 theme-version">v9.0</span>
        </a>
      </div>
      <div class="navbar-content">
        <div class="card pc-user-card">
          <div class="card-body">
            <div class="d-flex align-items-center">
              <div class="flex-shrink-0">
                <img src="https://ecommerce.html-5.me/storage/app/public/{{ Auth::user()->photo }}" alt="user-image" class="user-avtar wid-45 rounded-circle" />
              </div>
              <div class="flex-grow-1 ms-3 me-2">
                <h6 class="mb-0"><?php echo Auth::user()->username ?></h6>
                <small>
                  <?php if(Auth::user()->account_type == 'admin') { ?>Administrator<?php } elseif (Auth::user()->account_type == 'manager'){ ?>
                    Manager
                  <?php }else{ ?>
                    <?php echo Auth::user()->full_name; ?>
                  <?php } ?>
                </small>
              </div>
              <a class="btn btn-icon btn-link-secondary avtar" data-bs-toggle="collapse" href="#pc_sidebar_userlink">
                <svg class="pc-icon">
                  <use xlink:href="#custom-sort-outline"></use>
                </svg>
              </a>
            </div>
            <div class="collapse pc-user-links" id="pc_sidebar_userlink">
              <div class="pt-3">
                <a href="{{ route('user.profile', Auth::user()->id) }}">
                  <i class="ti ti-user"></i>
                  <span>My Account</span>
                </a>
                <a href="{{route('logout')}}">
                  <i class="ti ti-power"></i>
                  <span>Logout</span>
                </a>
              </div>
            </div>
          </div>
        </div>

        <ul class="pc-navbar">
          <li class="pc-item pc-caption">
            <label>Navigation</label>
          </li>
          <?php if ((Auth::user()->account_type == "manager") && Auth::user()->status == "active") { ?>
            <li class="pc-item">
              <a href="{{route('users')}}" class="pc-link">
                <svg class="pc-icon">
                  <use xlink:href="#custom-profile-2user-outline"></use>
                </svg>
                <span class="pc-mtext">Users</span>
              </a>
            </li>
          <?php } ?>
          <li class="pc-item">
            <a href="{{route('home')}}" class="pc-link">
              <svg class="pc-icon">
                <use xlink:href="#custom-box-1"></use>
              </svg>
              <span class="pc-mtext">Home</span>
            </a>
          </li>
          <li class="pc-item">
            <a href="{{route('main_categories')}}" class="pc-link">
              <svg class="pc-icon">
                <use xlink:href="#custom-element-plus"></use>
              </svg>
              <span class="pc-mtext">Main Categories</span>
            </a>
          </li>
          <li class="pc-item">
            <a href="{{route('sub_categories.all')}}" class="pc-link">
              <svg class="pc-icon">
                <use xlink:href="#custom-data"></use>
              </svg>
              <span class="pc-mtext">Sub Categories</span>
            </a>
          </li>
          <li class="pc-item">
            <a href="{{route('show.brands')}}" class="pc-link">
              <span class="pc-micon">
                <svg class="pc-icon">
                  <use xlink:href="#custom-story"></use>
                </svg>
              </span>
              <span class="pc-mtext">Brands</span>
            </a>
          </li>
          <li class="pc-item">
            <a href="{{ route('show.wishlist', Auth::user()->id) }}" class="pc-link">
              <i class="bi bi-suit-heart-fill fs-5"></i>
              <span class="pc-mtext">Wishlist</span>
            </a>
          </li>
          <li class="pc-item">
            <a href="{{ route('show.cart', Auth::user()->id) }}" class="pc-link">
              <svg class="pc-icon">
                <use xlink:href="#custom-bag"></use>
              </svg>
              <span class="pc-mtext">Cart</span>
            </a>
          </li>
          <li class="pc-item">
            <a href="{{ route('customer.orders.index') }}" class="pc-link">
              <i class="bi bi-list-check fs-5"></i>
              <span class="pc-mtext">My Orders</span>
            </a>
          </li>
          <?php if ((Auth::user()->account_type == "manager" || Auth::user()->account_type == "admin") && Auth::user()->status == "active") { ?>
            <li class="pc-item">
              <a href="{{route('products.create')}}" class="pc-link">
                <svg class="pc-icon">
                  <use xlink:href="#custom-add-outline"></use>
                </svg>
                <span class="pc-mtext">Add Product</span>
              </a>
            </li>
            <li class="pc-item">
              <a href="{{route('show.provinces')}}" class="pc-link">
                <i class="bi bi-geo-alt fs-4"></i>
                <span class="pc-mtext">Provinces</span>
              </a>
            </li>
            <li class="pc-item">
              <a href="{{route('show.payment.methods')}}" class="pc-link">
                <i class="bi bi-credit-card fs-4"></i>
                <span class="pc-mtext">Payment Methods</span>
              </a>
            </li>
            <li class="pc-item">
              <a href="{{route('admin.orders.index')}}" class="pc-link">
                <i class="bi bi-box-seam fs-4"></i>
                <span class="pc-mtext">Manage Orders</span>
              </a>
            </li>
          <?php } ?>
          <?php if (Auth::user()->account_type == "manager" && Auth::user()->status == "active") { ?>
            <li class="pc-item">
              <a href="{{route('terms.conditions')}}" class="pc-link">
                <i class="bi bi-file-earmark-text fs-4"></i>
                <span class="pc-mtext">Terms & Conditions</span>
              </a>
            </li>
          <?php } ?>
        </ul>
      </div>
    </div>
  </nav>
  <!-- [ Sidebar Menu ] end -->

  <!-- [ Header Topbar ] start -->
  <header class="pc-header">
    <div class="header-wrapper"> <!-- [Mobile Media Block] start -->
      <div class="me-auto pc-mob-drp">
        <ul class="list-unstyled">
          <!-- ======= Menu collapse Icon ===== -->
          <li class="pc-h-item pc-sidebar-collapse">
            <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
              <i class="ti ti-menu-2"></i>
            </a>
          </li>
          <li class="pc-h-item pc-sidebar-popup">
            <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
              <i class="ti ti-menu-2"></i>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </header>
  <!-- [ Header ] end -->