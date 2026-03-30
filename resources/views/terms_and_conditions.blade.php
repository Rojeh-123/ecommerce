<?php
  use Illuminate\Support\Facades\Auth;
?>
@include('sidebar')
<!-- [ Main Content ] start -->
<div class="pc-container">
  <div class="pc-content">

    <!-- breadcrumb -->
    <div class="page-header">
      <div class="page-block">
        <div class="row align-items-center">

          <div class="col-md-12">
            <?php echo $bread_crumb ?>
          </div>

          <div class="col-md-12">
            <div class="page-header-title">
              <h2 class="mb-0">Terms & Conditions</h2>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="row">
      <div class="col-sm-12">
        <div class="ecom-wrapper">

          <div class="container py-4">
            <div class="row g-4">
                <div class="col">
                    <div class="form-floating">
                        <textarea class="form-control" placeholder="Write the website's Terms & Conditions" id="terms_and_conditions" style="height: 100px"><?php if($terms_and_conditions){ echo $terms_and_conditions->text; } ?></textarea>
                        <label for="terms_and_conditions">Terms & Conditions</label>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <?php if(Auth::user()->account_type == "manager" && Auth::user()->status == "active"){ ?>
                    <div class="col text-end">
                        <button class="btn btn-primary rounded" onclick="add_terms_conditions()">
                            Save Terms & Conditions
                        </button>
                    </div>
                <?php } ?>
            </div>
          </div>

        </div>
      </div>
    </div>
    
    <div id="toast-success" class="toast-success">
        <span style="margin-right:8px;">✔️</span>
        Saved successfully
    </div>
  </div>
</div>

<!-- Required Js -->
<script src="{{asset('assets/js/plugins/popper.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/simplebar.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/fonts/custom-font.js')}}"></script>
<script src="{{asset('assets/js/pcoded.js')}}"></script>
<script src="{{asset('assets/js/plugins/feather.min.js')}}"></script>

<style>
    .toast-success {
        position: fixed;
        bottom: 20px;
        right: 20px;

        padding: 12px 20px;
        border-radius: 12px;

        /* Dark Bluish Glass */
        background: rgba(0, 64, 255, 0.65); /* 👈 أزرق غامق */
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);

        /* Border + glow */
        border: 1px solid rgba(100, 150, 255, 0.25);
        border-left: 3px solid rgba(0, 64, 255, 0.4);
        box-shadow: 
            0 10px 30px rgba(0, 0, 0, 0.5),
            0 0 15px rgba(100, 150, 255, 0.2),
            inset 0 0 8px rgba(255, 255, 255, 0.05);

        color: #e6f0ff; /* نص فاتح مائل للأزرق */
        font-weight: 500;

        opacity: 0;
        transform: translateY(20px) scale(0.95);
        transition: all 0.4s ease;

        z-index: 9999;
    }

    .toast-success.show {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
</style>

<script>
    function showToast() {
        const toast = document.getElementById('toast-success');
        toast.classList.add('show');

        setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    function add_terms_conditions() {
        $.ajax({
            type: "POST",
            url: "{{ url('/terms_and_conditions/store') }}",
            data: {
                text: $('#terms_and_conditions').val(),
                _token: "{{ csrf_token() }}"
            },
            success: function(data) {
                showToast();
            },
            error: function(req, err) {
                console.error("AJAX Error:", err);
                console.error("Response:", req.responseText);
            }
        })
    }
</script>

@include('theme_settings')

</body>

</html>