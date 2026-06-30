<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
    <div class="col">
    <a href="<?= url_to('items-adjustment-list') ?>"
    class="back">&larr;
    <?= lang('Items.adjustmentTitle') ?></a>
    <h2><?= esc($title) ?></h2>
    </div>

    <?php if (auth()->user()->can('itemsadjustment.create')): ?>
    <div class="col-auto">
 
    <button type="button" id="btn-new" class="d-inline-flex align-items-center btn btn-secondary text-decoration-none px-3 rounded-pill"><?= lang('Items.new') ?></button>
    </div>
    <?php endif ?>

    </div>    

</x-page-head>

    <div class="row">
        <div class="col-lg-8">

        <x-admin-box>
                    <div id="adjustment-form-container">
                        <div id="hx_response"></div>
                        <?= view('App\Modules\Items\Views\adjustment\form') ?>
                    </div>

            </x-admin-box>
        </div>

        <div class="col-lg-4">
            <x-admin-box>
            

                    <h5 class="card-title">Information</h5>
                    <p class="text-muted">Use this form to adjust item stock levels.</p>
                    
                    <hr>
                    
                    <h6>Adjustment Types:</h6>
                    <ul>
                        <li><strong>Set Stock:</strong> Sets stock to exact value</li>
                        <li><strong>Add Stock:</strong> Increases current stock</li>
                        <li><strong>Subtract Stock:</strong> Decreases current stock</li>                        
                    </ul>

            </x-admin-box>
        </div>
    </div>

<?= $this->endSection() ?>



<?php $this->section('scripts') ?>


<?= asset_link('admin/jqueryui/jquery-ui.min.css', 'css') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.js', 'js') ?>


<script>
$(document).ready(function () {
  $("#item_code").autocomplete({
    source: function (request, response) {
      $.ajax({
        url: "<?= $adminLink . 'searchItem/' ?>",
        type: "GET",
        dataType: "json",
        data: {
          term: request.term, // Send the search term
        },
        success: function (data) {
          response(
            $.map(data, function (item) {
              return {
                label: item.title_display, // Display name
                value: item.code, // Input value
                id: item.id, // Supplier ID
                code: item.code,
                title: item.title,
                current_stock: item.current_stock,
              };
            }),
          );
        },
      });
    },
    minLength: 2, // Minimum characters to start search
    select: function (event, ui) {
      $("#item_name").val(ui.item.title); // Set selected value
      $("#item_id").val(ui.item.id); // Set hidden item ID
      $("#item_code").val(ui.item.code);
      $("#current_stock").val(ui.item.current_stock);
      
    },
  });
});
</script>



<script>


$(document).ready(function() {
    
    // When the button with ID 'btn-new' is clicked
    $('#btn-new').on('click', function() {
        
        // Option 1: The simplest way to reset to default values
        //$('#adjustmentForm')[0].reset();

        // Option 2: Manually clear fields (if you want more control)
        // This is useful if you want to keep the 'date' but clear the 'quantity'
        
        //$('#adjustmentForm').find('input[type=text], input[type=number], textarea').val('');
        //$('#adjustmentForm').find('select').val('Add stock'); // Set default dropdown
        $('input[name="item_id"]').val('');
        $('input[name="item_code"]').val('');
        $('input[name="item_name"]').val('');
        $('input[name="current_stock"]').val('');
        $('input[name="quantity"]').val('');
        
        
        // Optional: Focus back on the first field (Item code)
        $('input[name="item_code"]').focus();
        
        
    });
});    

<?php
$minDate = date('Y-m-d', strtotime("-5 years"));
$maxDate = date('Y-m-d', strtotime("today"));
?>

flatpickr("#adjustment_date", {
    enableTime: false,    // Disable time selection (date only)
    dateFormat: "Y-m-d",  // Format as YYYY-MM-DD
    minDate: "<?= $minDate ?>",
    maxDate: "<?= $maxDate ?>",
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
  });

document.body.addEventListener('htmx:afterSwap', function(event) {
    if (event.detail.target.id === 'adjustment-form-container') {
        // Re-initialize any plugins if needed
        console.log('Form swapped successfully');
    }
});

// Get item stock when item is selected
function updateItemStock(select) {
    const itemId = select.value;
    if (!itemId) {
        document.getElementById('current-stock-display').innerHTML = '-';
        return;
    }

    fetch(`<?= $adminLink.'get-stock' ?>/${itemId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('current-stock-display').innerHTML = 
                    `${parseFloat(data.current_stock).toFixed(2)} ${data.unit}`;
            }
        })
        .catch(error => console.error('Error:', error));
}

</script>



<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);
        }
    });

    // Add event listener for `hx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
        }
        alert("An error occurred: " + event.detail.xhr.statusText);
    });

</script>


<?= $this->endSection() ?>