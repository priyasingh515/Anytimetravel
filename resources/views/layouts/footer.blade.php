  <!--footer section start-->
        <footer class="footer-section">
            
            <div class="footer-wrapper pt-120 position-relative z-1 overflow-hidden has-banner">
                <div class="container">
                    <div class="row justify-content-between">
                        <div class="col-xl-5 col-lg-5">
                            <div class="footer-widget widget-basic">
                                <h3 class="widget-title-large mb-4 text-white">Do You Have a Question? Do not hesitate to ask.Remarks</h3>
                                <p class="mb-40">Without high-quality intellectual capital, compellingly accelerate mission-critical procedures and integrated preparedness.</p>
                                <div class="phone-box d-flex align-items-center">
                                    <span class="icon-wrapper d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white"><i class="flaticon-phone-call"></i></span>
                                    <h4 class="text-white ms-3 mb-0">@if($setting->phone){{@$setting->phone}}@else {{@$setting->phone2}}@endif</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-7">
                            <div class="ms-lg-5 ms-xl-0 mt-5 mt-lg-0">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <a href="" class="footer-logo d-inline-block"><img src="{{asset('/logo/'.@$setting->logo)}}" alt="logo" style="wisth:70px;height:60px;"></a>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-end">
                                            <div class="footer-social d-inline-block text-start">
                                                <h6 class="text-white">Follow us on</h6>
                                                <ul class="footer-social-list">
                                                    <li><a href="{{@$setting->facebook}}"><i class="fab fa-facebook-f"></i></a></li>
                                                    <li><a href="{{@$setting->whatsapp}}"><i class="fab fa-whatsapp "></i></a></li>
                                                    <li><a href="{{@$setting->twitter}}"><i class="fab fa-twitter"></i></a></li>
                                                    <li><a href="{{@$setting->instagram}}"><i class="fab fa-instagram"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-30">
                                    <div class="col-sm-4">
                                        <div class="footer-widget footer-nav-widget mb-5 mb-sm-0">
                                            <h6 class="widget-title text-white mb-3">Links</h6>
                                            <ul class="footer-nav">
                                                <li><a href="{{URL::to('/about')}}">Our Company</a></li>
                                                <li><a href="{{URL::to('/contact')}}">Contact us</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="footer-widget footer-nav-widget mb-5 mb-sm-0">
                                            <h6 class="widget-title text-white mb-3">Policies</h6>
                                            <ul class="footer-nav">
                                                <li><a href="{{URL::to('/termandcondition')}}" target="_blank">T&C</a></li>
                                                <li><a href="{{URL::to('/privacypolicy')}}" target="_blank">Privacy Policy</a></li>
                                                <li><a href="{{URL::to('/disclaimer')}}" target="_blank">Disclaimer</a></li>
                                                <li><a href="{{URL::to('/refundpolicy')}}" target="_blank">Refund Policy</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-copyright">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-sm-7">
                                <div class="copyright-text">
                                    <p class="mb-0">&copy; {{@$setting->copyright}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!--footer section end-->