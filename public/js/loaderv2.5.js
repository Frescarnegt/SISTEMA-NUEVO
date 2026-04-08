function initComponent() {
    return {
        loaderOn: true,
        loaderTimeout: null,
        inicio(){
            window.addEventListener("loaderEvent", (e) => {
                const value = e.detail.loader;
                var time_loader = 0

                // verificar la ruta del dominio contiene .local
                if(window.location.hostname.includes('.local')){
                    time_loader = 10
                }else{
                    time_loader = this.randomBetween(10000, 40000);
                }



                // Si el loader se activa, se muestra inmediatamente
                if (value === true) {
                    if (this.loaderTimeout) {
                        clearTimeout(this.loaderTimeout);
                        this.loaderTimeout = null;
                    }
                    this.loaderOn = true;
                }

                // Si el loader se desactiva, espera 5 segundos
                if (value === false) {
                    this.loaderTimeout = setTimeout(() => {
                        this.loaderOn = false;
                        this.loaderTimeout = null;
                    }, time_loader);
                }
            });
        },

        randomBetween(min, max) {
            return Math.floor(Math.random() * (max - min + 1)) + min;
        },
    }
}

function loader(value){
    // console.log('loader', value)
    window.dispatchEvent(new CustomEvent('loaderEvent', {detail: {loader: value}}))
}