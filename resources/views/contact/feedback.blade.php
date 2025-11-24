<style>
    .zf_lB_Dimmer_863520 {
        position: fixed;
        top: 0px;
        left: 0px;
        right: 0px;
        bottom: 0px;
        background: rgb(0, 0, 0);
        opacity: 0.8;
        z-index: 10000000;
    }

    .zf_lB_Container_863520 {
        position: fixed;
        background-color: white;
        margin: 0;
        margin-right: 0px;
        padding: 0;
        height: 1290px;
        width: 70%;
        top: 50%;
        left: 50%;
        margin-right: -50%;
        transform: translate(-50%, -50%);
        border: 7px solid #7C7C7C;
        max-height: calc(100% - 60px);
        z-index: 999999;
        transition: height 0.5s ease;
        outline: none;
    }

    p {
        margin-bottom: 10px;
    }

    .zf_lB_Wrapper_863520 {
        position: fixed;
        top: 50%;
        left: 50%;
        margin-left: 0;
        margin-top: -180px;
        z-index: 10000001;
    }

    .zf_main_id_863520 {
        height: calc(100% - 0px);
        display: flex;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .zf_lb_closeform_863520 {
        position: absolute;
        right: -20px;
        background: #2f2e2e;
        padding: 0;
        border-radius: 50%;
        width: 34px;
        height: 34px;
        top: -15px;
        cursor: pointer;
        border: 2px solid #d9d9d9;
    }

    .zf_lb_closeform_863520:before,
    .zf_lb_closeform_863520:after {
        position: absolute;
        left: 16px;
        content: ' ';
        height: 19px;
        width: 2px;
        top: 7px;
        background-color: #f7f7f7;
    }

    .zf_lb_closeform_863520:before {
        transform: rotate(45deg);
    }

    .zf_lb_closeform_863520:after {
        transform: rotate(-45deg);
    }

    .fadeIn {
        -webkit-animation-name: fadeIn;
        animation-name: fadeIn;
        -webkit-animation-duration: 1s;
        animation-duration: 1s;
        -webkit-animation-fill-mode: both;
        animation-fill-mode: both;
        display: block !important;
    }

    @-webkit-keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    @keyframes fadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }


    @media screen and (min-device-width: 10px) and (max-device-width: 380px) {
        .zf_lB_Container_863520 {
            width: 270px !important;
        }
    }

    @media screen and (min-device-width: 360px) and (max-device-width: 480px) {
        .zf_lB_Container_863520 {
            width: 350px !important;
        }
    }

    @media screen and (min-device-width: 440px) and (max-device-width: 500px) {
        .zf_lB_Container_863520 {
            width: 380px !important;
        }
    }

    @media only screen and (min-width:500px) and (max-width:600px) {
        .zf_lB_Container_863520 {
            width: 450px;
        }
    }

    @media only screen and (min-width:601px) and (max-width:700px) {
        .zf_lB_Container_863520 {
            width: 540px;
        }
    }

    @media only screen and (min-width:700px) and (max-width:800px) {
        .zf_lB_Container_863520 {
            width: 650px;
        }
    }

    @media screen and (min-device-width: 801px) and (max-device-width: 1268px) {
        .zf_lB_Container_863520 {
            width: 750px !important;
        }
    }
</style>


<button id="zf_button_863520" style="display: none;">Form</button>



<script type="text/javascript">
    (function() {
        try {

            if (document.readyState == "complete") {
                onloadActions_863520();
            } else {
                window.addEventListener('load', function() {
                    onloadActions_863520();
                }, false);
            }

            function onloadActions_863520() {
                constructDiv_863520();
                showZForm_863520();
            }

            function constructDiv_863520() {
                var iframeDiv = document.createElement("div");
                iframeDiv.setAttribute('id', 'WsVxe4zdNCpJ4STsVFza8KdwhSEtkjKk9C48a29Z7mY_863520');
                iframeDiv.setAttribute('class', 'zf_main_id_863520');

                var closeFormDiv = document.createElement("div");
                closeFormDiv.setAttribute('id', 'deleteform_863520');
                closeFormDiv.setAttribute('class', 'zf_lb_closeform_863520');
                closeFormDiv.setAttribute('tabindex', 0);


                var containerDiv = document.createElement("div");
                containerDiv.setAttribute('id', 'containerDiv_863520');
                containerDiv.setAttribute('class', 'zf_lB_Container_863520 fadeIn');
                containerDiv.appendChild(iframeDiv);
                containerDiv.appendChild(closeFormDiv);

                var wrapperDiv = document.createElement("div");
                wrapperDiv.setAttribute('class', 'zf_lB_Wrapper_863520');
                wrapperDiv.appendChild(containerDiv);


                var dimmerDiv = document.createElement("div");
                dimmerDiv.setAttribute('class', 'zf_lB_Dimmer_863520');
                dimmerDiv.setAttribute('elname', 'popup_box');

                var mainDiv = document.createElement("div");
                mainDiv.setAttribute('id', 'formsLightBox_863520');
                mainDiv.style.display = "none";
                mainDiv.appendChild(wrapperDiv);
                mainDiv.appendChild(dimmerDiv);

                document.body.appendChild(mainDiv);

            }
            // redirecting it to contact page on clicking close button
            document.addEventListener("DOMContentLoaded", function() {
                document.addEventListener("click", function(e) {
                    if (e.target && e.target.id === "deleteform_863520") {
                        // redirect to Laravel contact route
                        window.location.href = "{{ route('contact') }}";
                    }
                });
            });

            function showZForm_863520() {
                var iframe = document.getElementById("WsVxe4zdNCpJ4STsVFza8KdwhSEtkjKk9C48a29Z7mY_863520").getElementsByTagName("iframe")[0];
                if (iframe == undefined || iframe.length == 0) {
                    loadZForm_863520();

                }
                document.getElementById("formsLightBox_863520").style.display = "block";
                document.body.style.overflow = "hidden";
                setTimeout(function() {
                    var containerDiv = document.getElementById("containerDiv_863520");
                    containerDiv.setAttribute('tabindex', '-1');
                    containerDiv.focus();
                }, 100);
            }

            function deleteZForm_863520() {
                var divCont = document.getElementById("formsLightBox_863520");
                divCont.style.display = "none";
                document.body.style.overflow = "";

                var iframe = document.getElementById("WsVxe4zdNCpJ4STsVFza8KdwhSEtkjKk9C48a29Z7mY_863520").getElementsByTagName("iframe")[0];
                iframe.remove();
            }

            function loadZForm_863520() {
                var iframe = document.getElementById("WsVxe4zdNCpJ4STsVFza8KdwhSEtkjKk9C48a29Z7mY_863520").getElementsByTagName("iframe")[0];
                if (iframe == undefined || iframe.length == 0) {
                    var f = document.createElement("iframe");
                    f.src = getsrcurlZForm_863520('https://forms.zohopublic.in/healthmindsconsultingpvtlt1/form/ServiceSatisfaction/formperma/WsVxe4zdNCpJ4STsVFza8KdwhSEtkjKk9C48a29Z7mY?zf_rszfm=1');

                    f.style.border = "none";
                    f.style.minWidth = "100%";
                    f.style.overflow = "hidden";
                    var d = document.getElementById("WsVxe4zdNCpJ4STsVFza8KdwhSEtkjKk9C48a29Z7mY_863520");
                    d.appendChild(f);

                    var deleteForm = document.getElementById("deleteform_863520");
                    deleteForm.onclick = deleteZForm_863520;
                    deleteForm.addEventListener("keydown", function(event) {
                        if (event.key === "Enter" || event.keyCode === 13 || event.key === " " || event.keyCode === 32) {
                            event.preventDefault();
                            deleteZForm_863520();
                        }
                    });



                    window.addEventListener('message', function() {
                        var evntData = event.data;
                        if (evntData && evntData.constructor == String) {
                            var zf_ifrm_data = evntData.split("|");
                            if (zf_ifrm_data.length == 2 || zf_ifrm_data.length == 3) {
                                var zf_perma = zf_ifrm_data[0];
                                var zf_ifrm_ht_nw = (parseInt(zf_ifrm_data[1], 10) + 15) + "px";
                                var iframe = document.getElementById("WsVxe4zdNCpJ4STsVFza8KdwhSEtkjKk9C48a29Z7mY_863520").getElementsByTagName("iframe")[0];
                                if ((iframe.src).indexOf('formperma') > 0 && (iframe.src).indexOf(zf_perma) > 0) {
                                    var prevIframeHeight = iframe.style.height;

                                    var zf_tout = false;
                                    if (zf_ifrm_data.length == 3) {
                                        iframe.scrollIntoView();
                                        zf_tout = true;
                                    }

                                    if (prevIframeHeight != zf_ifrm_ht_nw) {
                                        if (zf_tout) {
                                            setTimeout(function() {
                                                iframe.style.minHeight = zf_ifrm_ht_nw;
                                                var containerDiv = document.getElementById("containerDiv_863520");
                                                containerDiv.style.height = zf_ifrm_ht_nw;
                                            }, 500);
                                        } else {
                                            iframe.style.minHeight = zf_ifrm_ht_nw;
                                            var containerDiv = document.getElementById("containerDiv_863520");
                                            containerDiv.style.height = zf_ifrm_ht_nw;
                                        }
                                    }
                                }
                            }
                        }

                    }, false);
                }
            }



            function getsrcurlZForm_863520(zf_src) {
                try {

                    if (typeof ZFAdvLead !== "undefined" && typeof zfutm_zfAdvLead !== "undefined") {
                        for (var prmIdx = 0; prmIdx < ZFAdvLead.utmPNameArr.length; prmIdx++) {
                            var utmPm = ZFAdvLead.utmPNameArr[prmIdx];
                            var utmVal = zfutm_zfAdvLead.zfautm_gC_enc(ZFAdvLead.utmPNameArr[prmIdx]);
                            if (typeof utmVal !== "undefined") {
                                if (utmVal != "") {
                                    if (zf_src.indexOf('?') > 0) {
                                        zf_src = zf_src + '&' + utmPm + '=' + utmVal; //No I18N
                                    } else {
                                        zf_src = zf_src + '?' + utmPm + '=' + utmVal; //No I18N
                                    }
                                }
                            }
                        }
                    }

                    if (typeof ZFLead !== "undefined" && typeof zfutm_zfLead !== "undefined") {
                        for (var prmIdx = 0; prmIdx < ZFLead.utmPNameArr.length; prmIdx++) {
                            var utmPm = ZFLead.utmPNameArr[prmIdx];
                            var utmVal = zfutm_zfLead.zfutm_gC_enc(ZFLead.utmPNameArr[prmIdx]);
                            if (typeof utmVal !== "undefined") {
                                if (utmVal != "") {
                                    if (zf_src.indexOf('?') > 0) {
                                        zf_src = zf_src + '&' + utmPm + '=' + utmVal; //No I18N
                                    } else {
                                        zf_src = zf_src + '?' + utmPm + '=' + utmVal; //No I18N
                                    }
                                }
                            }
                        }
                    }
                } catch (e) {}
                return zf_src;
            }


        } catch (e) {}
    })();
</script>