<style>
.razorpayMain {
    background: black;
}
</style>

<body class="razorpayMain">
    <!-- zwPUjLZZxkCSpK1ffIalavWY -->
    <button id="rzp-button1" style="display:none;">Pay</button>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
    var options = {
        "key": "rzp_test_XtjB02jaComjBW",
        //"key": "rzp_live_htXD6ArI3qEUfW",
        /* rzp_test_ae65k4rxnWcdPq */
        "amount": "<?php echo $amount; ?>", // 2000 paise = INR 20
        "name": "Art Home Decor",
        "description": "Welcome to Art Home Decor payment page",
        "image": "<?php echo $this->config->item('base_url_views'); ?>images/logo/logo-1.png",
        "handler": function(response) {
            window.location.href = "<?php echo $this->config->item('base_url'); ?>billship/rozarpayupdate/" +
                response.razorpay_payment_id;
            /* alert(response.razorpay_payment_id);*/
        },
        "prefill": {
            "name": "<?php echo $name; ?>",
            "email": "<?php echo $email; ?>"
        },
        "notes": {
            "address": "Hello World"
        },
        "theme": {
            "color": "#fdda00"
        }
    };
    var rzp1 = new Razorpay(options);
    document.getElementById('rzp-button1').onclick = function(e) {
        rzp1.open();
        e.preventDefault();
    }
    var el = document.getElementById('rzp-button1');
    el.onclick();
    </script>
</body>