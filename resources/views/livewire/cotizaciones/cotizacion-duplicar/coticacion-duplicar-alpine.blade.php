<script>
    function coticacionDuplicar(){
        return {
            isMobile: false,
            isAndroid: false,

            inicio(){
                ua = navigator.userAgent.toLowerCase();
                this.isAndroid = ua.indexOf("android") > -1; //&& ua.indexOf("mobile");
                this.isMobile = ua.indexOf("mobile") > -1; 
            },
        }
    }
</script>