@extends('layouts.app')
    @section('content')
    <!--breadcrumb section start-->
    <section class="breadcrumb-section position-relative z-2 overflow-hidden mt--75">
        <img src="{{ asset('assets/img/shapes/tire-print-left.png')}}" alt="tire print" class="position-absolute start-0 z-1 tire-print">
        <img src="{{ asset('assets/img/shapes/tire-print-right.png')}}" alt="tire print" class="position-absolute end-0 z-1 tire-print">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="breadcrumb-content-wrapper text-center position-relative z-3">
                        <h1 class="text-white">About Anytime Travels</h1>
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item text-white fw-500"><a href="{{URL::to('/')}}">Home</a></li>
                            <li class="breadcrumb-item text-white fw-500">Terms</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--breadcrumb section end-->

    <section class="h3-progress ptb-50">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-12 col-md-12">
                    <div class="equipment-details-content">
                   <h2 class="eqd-title mb-30 position-relative d-inline-block ptb-50">T&C of Anytime Travels SERVICES PVT LTD</h2>


                   <ul class="eqd-list">
                    <li class="fw-500 fs-md">
                        Hereafter, "Travels Anytime" refers to "Travels Anytime  Services Private Limited," and "Customer" or "User" refers to the individual who has reserved a vehicle from Travels Anytime  after accepting all of the terms and conditions listed below.
                    </li>

                    <li class="fw-500 fs-md">
                        Changes to the terms and conditions are possible at any time, and Travels Anytime has the right to make them without giving notice. It is always advised that customers review the policies before making a reservation.
                    </li>

                    <li class="fw-500 fs-md">
                        An online marketplace that aggregates car rental companies is called Travels Anytime. It does not run its own operations for vehicle services. To offer customers a wide selection of vehicles, it has partnered with other car rental companies in various places.
                    </li>
                </ul>
                <br>
                <div class="iv_feature_accordion">
                                    <div class="accordion" id="iv_ft_accordion">
                                        <?php $sn=1;?>
                                        @foreach($terms as $index => $value)
                                        <div class="accordion-item">
                                            <div class="accordion-header">
                                                <a href="#collapse{{$index}}" class="accordion-button" data-bs-toggle="collapse">{{$sn++}}. {{$value->title}}</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="collapse{{$index}}" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                                <p>{{$value->description}}<br></p>
                                                                <!-- <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Documents needed to rent a Self Drive car: A valid Driving License (LMV) / Passport / Aadhar Card/ Occupation Job & Business/ student id card need visiting card, id card, etc.</li> -->

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                        <!-- <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#two" class="accordion-button collapsed" data-bs-toggle="collapse">2. Right to say No</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="two" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Aapni has all the right to refuse renting a car to any person whomsoever considered unfit to drive or does not fulfill all or any of the requisite requirements, our T&C.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Aapni has all the right to Bookings canceled with a retion our T&C any douts.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#three" class="accordion-button collapsed" data-bs-toggle="collapse">3. Breakdown</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="three" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>In case of vehicle breakdown, it is the user`s duty to inform Aapni immediately. Customers are advised not to drive the car if it gets damaged in an accident or develop any faults.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>If the vehicle cannot be repaired at the location of breakdown, a replacement vehicle will be provided by Aapni, subject to availability.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>If any problem of vhicles so check all Miter alarms befor driving or after and infomed our cont. 1800-889-3787 and RSA of all type vhicles company. After informed RSA services provided ASAP times on rech location near by help.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#four" class="accordion-button collapsed" data-bs-toggle="collapse">4. Theft Protection</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="four" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The renter should make sure that the vehicle is properly locked when unattended and must not be parked in no-parking zone or any public area for long periods.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The renter is completely responsible for the security of vehicle and in the event of theft is liable to pay the calculative amount.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#five" class="accordion-button collapsed" data-bs-toggle="collapse">5. Member's Responsibility</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="five" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Member is violating the law or Anytime Travels rules, for example by overspeeding or driving drunk, the member will be responsible for all damage, liability, and fines and could face legal action</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The renters cannot use Aapni's vehicle as a taxi or for transporting people in exchange of money; it is solely for the purpose of personal use.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The user cannot be under the influence of Alcohol and/or any other narcotic substance which can impair the user’s ability to drive.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The user must ensure that the number of passengers in the vehicle does not exceed the number of seat belts provided in the vehicle.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The vehicle cannot be used for any activity which is deemed illegal by the Indian penal code. Customers are not allowed to carry arms, ammunitions and banned drugs.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#six" class="accordion-button collapsed" data-bs-toggle="collapse">6. Late Pick-ups / Early Drop-offs</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="six" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The rental starts and finishes according to the pickup and drop-off dates and times documented. Aapni is not liable to provide any refunds for an unused time if a car is picked up late or dropped off early.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#seven" class="accordion-button collapsed" data-bs-toggle="collapse">7. Traffic violation</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="seven" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The renter is solely liable to pay for any traffic violation tickets received during their journey. The renter will pay the charge if the traffic department will sent the violation tickets directly to the company.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#eight" class="accordion-button collapsed" data-bs-toggle="collapse">8. Cancellation</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="eight" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Rs 500 will be deducted from the security or advance payment, if the cancellation information is given to the company after the reporting time of the cab. The cancellation can be done over the phone before a day of scheduled reporting time.</li>
                                                                
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#nine" class="accordion-button collapsed" data-bs-toggle="collapse">9. Security deposit</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="nine" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The renter has to pay a total amount of Rs 5000 for taking any economy budget car as a security deposit and Rs 5,000 for luxury car. At the time of delivery of the Vehicle to the User.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Aapni shall have the right to block an advance deposit in case of any unpaid dues as per these Terms and Conditions and/or damage to the Vehicle.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#ten" class="accordion-button collapsed" data-bs-toggle="collapse">10. As your information</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="ten" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Renter whole shoal are responsible for maintaining the Safety & Traffic rules. Fill the checklist point and Check vehicle in the Anytime Travels.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#eleven" class="accordion-button collapsed" data-bs-toggle="collapse">11. Smoking, Drinking and eating is not allowed in the Anytime Travels vehicles.</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="eleven" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Member must co-operate with the representative of Anytime Travels in taking a photo of Vehicle along with Member, which is meant for safety of Member and record purposes of Anytime Travels</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Cleaning required (interiors) Washing of removable s (for foot mats etc) would be charged @500/. Interior Washing / Dry cleaning (for seat covers, door panels) would be charged @1000/</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#twelve" class="accordion-button collapsed" data-bs-toggle="collapse">12. Over Speeding</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="twelve" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The Vehicle may be enabled with speed governor in compliance with the applicable Government regulations that limits speed of the Vehicle up to 80 km/h. You will also be notified by SMS on your registered number. Over Speed Fine @ 500 will be deducted.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#thirteen" class="accordion-button collapsed" data-bs-toggle="collapse">13. Return Policy</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="thirteen" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Return the car to the same location and fill the end checklist to end your trip. Late return would be charged @ 250/hour in addition to the hourly fee for use of the vehicle.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#fourteen" class="accordion-button collapsed" data-bs-toggle="collapse">14. Days Extended</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="fourteen" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Member ensuring minimum 24 hours clear all extantion plan if any plan chenges so that Inform to Anytime Travels on application or website, on Call so that after approved by Anytime Travels Seniar Emp. then rent pay on time of days extended to company account.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#fifteen" class="accordion-button collapsed" data-bs-toggle="collapse">15. Damage Policy</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="fifteen" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Rules & Liability OF RENTER. IF Damage vhicles nominal so need to mutual understanding TO PAY COMPANY and major damages so company clam to insurance and customer liability FOR rent AS PER DAYS (APPLICABLE RENT 70%) with DEFRENCE AMOUNT OF INSURANCE Percentage depreciation amount for IDV calculation.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#sixteen" class="accordion-button collapsed" data-bs-toggle="collapse">16. Note</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="sixteen" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Payments owed by members will be deducted from the security deposit. If the security deposit does not cover such payments, the balance must be paid by the member electronically.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Read all T&C befor bookings our application or website and after booking Teams has checked all documents hard copy on vhicles delevery time and mandate bookigs members are available so that handover only permited members only.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#seventeen" class="accordion-button collapsed" data-bs-toggle="collapse">17. Membership Policy/Eligibility Criteria</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="seventeen" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels members must be at least 22 years of age.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels members should hold a valid Indian driving licence. If not an Indian citizen, member must have a valid International driving licence.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels members must be free from alcohol or drug related driving violations in the past five years.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels members must not have any driving accident history in their record.</li>
                                                                
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#eighteen" class="accordion-button collapsed" data-bs-toggle="collapse">18.Cancellation/Return Policy</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="eighteen" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>A user can cancel a booking either by calling our customer care number : 1800-889-3787 or by mailing us at care@Anytime Travels.com. Applicable refund will be credited back to the same mode and Name of payment used at the time of booking within 5 to 7 working days.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Following cancellation charges will apply based on cancellation time with respect to expected departure time of booking:</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>More than 48 hours before trip start time 20% of the booking amount</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Between 24-48 hours of trip start time 50% of the booking amount</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Less than 24 hours before trip start time 100% of the booking amount NO REFUND</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#nineteen" class="accordion-button collapsed" data-bs-toggle="collapse">19.Refund Policy</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="nineteen" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Securty Deposit Refund amount applicable based no any disput /return policy will get credited to the payment mode selected by customer in 2-3 working days.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Deposit amount may take 2-3 workings days to reflect in your account.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Every user must register on our website or through our mobile application. It is user’s responsibility to provide and maintain correct email address, contact number, postal address, and other account information at the time of registration. A user can book a vehicle only after he/she has registered with Rideinsta. The user must be 22 years of age or older and should hold a valid Indian driving license. If the user is not an Indian citizen, he/she must have a valid International driving license. Rideinsta reserves the sole right of granting membership to any applicant. Rideinsta can refuse membership to any applicant, even if he/she satisfies all the above criteria. An applicant, on application for membership, authorizes Rideinsta to verify the submitted documents through the concerned authorities. A user is not allowed to create multiple accounts.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#twentee" class="accordion-button collapsed" data-bs-toggle="collapse">20.Personal Information and Documents</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="twentee" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The user has to present a valid driving license at the vendor location before pickup. In case the user is unable to present the same, the booking shall stand canceled. If the user is not an Indian citizen, he/she must present a valid International driving license at the vendor location before pickup.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>In addition to the above, user has to produce any one of the following ORIGINAL Identity Proofs at the time of picking up the vehicle- Aadhar Card, Passport, Job ID Card or Visiting Card, etc.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t21" class="accordion-button collapsed" data-bs-toggle="collapse">21.Using Anytime Travels Services</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t21" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels vehicles can only be driven by registered members. Persons not registered on Anytime Travels, but accompanying Anytime Travels members are not allowed to drive the vehicle.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels vehicles can only be driven by registered members. Persons not registered on Anytime Travels, but accompanying Anytime Travels members are not allowed to drive the vehicle.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels vehicles are meant solely for personal use. Members can’t use Rideinsta vehicles for commercial use, such as using it as a taxi for transporting people.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels vehicles must not be used for any contests like races or for exhibitions.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels vehicles must not be used for towing, pushing and/or propelling another vehicle or object.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels vehicles must not be used by a user under the influence of any substance that impairs his/her ability to drive, like alcohol, drugs, narcotic substances. A zero-tolerance policy is adopted in such cases.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels vehicles must not be used for carrying out any crime or illegal activity.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels users must not drive a vehicle while using a mobile phone or any other mobile communication device in any manner whatsoever, with or without a hands-free device that may distract them from driving or otherwise engaging in similar activities that may be prohibited by the law.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels users are not allowed to carry the following items while driving the vehicle:</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Any object whose possession has been deemed illegal by the Indian penal code.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Weapons or any sharp or inflammable object which may cause damage to the vehicle or endanger human life.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Any other object which compromises the stability, safety or performance of the vehicle and/or the passengers.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels holds the right to refuse a booking if the user is found to possess any of the above items.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels vehicles must not be used for transporting objects that could – due to their size, shape, or weight – adversely impact the vehicle.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels vehicles can be used only in the Republic of India. Use of the vehicles is subject to the laws of India. The vehicle cannot be driven in areas where entry is prohibited by the central or state government.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The terms of vehicle use listed above are non-exhaustive. Any negligent or use in an abusive manner, as determined by Anytime Travels in its sole discretion, may be deemed a violation of these terms and conditions. Illegal use of the vehicle will be reported to the concerned authorities by Rideinsta followed by the suspension or termination of service immediately. In the case of non-compliance, appropriate actions may be taken against the user by the concerned local, state, and/or national authorities. In such scenario, the entire sum of security deposit will be retained by Rideinsta.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t22" class="accordion-button collapsed" data-bs-toggle="collapse">22. Anytime Travels Reservations</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t22" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels users are required to make reservations in advance and prior to pick-up. Bookings are done on a first come first serve basis. Availability of a particular vehicle at all times is not guaranteed by Rideinsta. Booking requests should be made at least 2 hours prior to pick-up time. Requests with a lesser time gap will not be entertained.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>If a user wishes to extend the duration of his/her booking, he/she can do so on the Anytime Travels website or mobile application. User can also get in touch with the Anytime Travels customer care. Extension depends on the availability of the vehicle for the requested period of time. Extra charges for the extended period of time will be calculated as per regular rates. Please refer Anytime Travels fee policy for more information.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>If your extension request is not approved or denied by Anytime Travels and you do not return the vehicle to the designated Anytime Travels drop-off location by the end of your original reservation time, Anytime Travels reserves the right to take possession of the vehicle from you immediately or any time thereafter, and at any location. In such an event,</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>You will be charged late fee, inconvenience fee and any other charges applicable as per Anytime Travels’s fee policy from the scheduled end time of your original booking till the time the vehicle is recovered from you.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>You will also be liable to pay any additional costs incurred by Anytime Travels in taking possession of the vehicle from you, and</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>You will not be provided any compensation or alternate means of transportation in such case and will not have the right to ride in the Anytime Travels vehicle any more.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>All expenses incurred during the rental period on the vehicle such as parking fee, fine, tickets/challans, etc. will be borne by the user.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Settling Claims Arising out of Accidents/Theft of Vehicles/Loss of Vehicles during Booking Period</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>In case of any accident related damage to the vehicle or theft of vehicle or in a case when the vehicle is lost or misplaced, the incident would be resolved mutually between the vehicle vendor and the user.</li>

                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t23" class="accordion-button collapsed" data-bs-toggle="collapse">23. Pick-up and Delivery of Vehicle</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t23" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The customer is expected to check, inspect and test ride the vehicle before taking delivery and convince himself/herself with regards to the quality of the vehicle.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Once the customer picks up the vehicle from the vendor, it is deemed that the customer is satisfied with the quality of the vehicle and absolves Anytime Travels of any liability that might arise due to any damage caused to life, health or property that should occur due to any mechanical malfunction of the vehicle or any of its parts or accessories.
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The vehicle has to be picked up from and dropped within the office timings of the vendors.
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>While returning the vehicle, the user must hand over the keys at the designated drop-off location. Trip will not be terminated until the keys are returned, and the user will be billed accordingly. The vehicle must be returned at the authorized Anytime Travels drop-off location only. If the user fails to return the vehicle to the designated drop-off location on time for any reason whatsoever, penalty will be levied on the user.
                                                                </li>

                                                            </ul>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#24" class="accordion-button collapsed" data-bs-toggle="collapse">24. Traffic Rules Violations</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="24" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels users will be responsible for any traffic rule violations (if any). This includes but is not limited to: incorrect parking, over-speeding, breaking red light at a signal and toll violations. The user will be liable for all the fines/penalty arising out of such violations. In case of such violations, the user must inform Anytime Travels immediately.
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels will inform the user about such an event, if it learns of such an event from a third party. The user will be required to pay the relevant fines/penalty to the concerned authorities and submit a proof of such payment to Anytime Travels. Anytime Travels is not obligated to inform the user, if the user has prior knowledge of such violations. Any unreported traffic rule violation will be solely the user’s responsibility and Anytime Travels will not bear any responsibility whatsoever.
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels users must not park a vehicle in no parking areas. User will be solely responsible for all the violation notices and towing charges (if any), if he/she leaves the vehicle in such a restricted zone. This may also lead to additional penalties being levied on the user, if the violation leads to unavailability of the Anytime Travels vehicle for other reservations.
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#25" class="accordion-button collapsed" data-bs-toggle="collapse">25.Other Terms and Conditions</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="25" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>In case of any damage caused to the vehicle during the period in which the vehicle is in possession of the customer, due to any accident or otherwise, whether or not due to the negligence of the customer, customer has to pay the amount for vehicle repairing.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The fare does not include fuel costs and the toll taxes to be paid.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Change of Vehicle: In case the vendor changes the type of vehicle due to some reason, Anytime Travels will refund the differential amount to the customer upon being intimated by the customers within 24 hours of the journey.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels is an aggregator that connects the vendor and the user. In case of any dispute, it should be resolved between the vendor and the user.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The vehicles and other suppliers providing travel or other services for Anytime Travels are independent contractors and not agents or employees of Anytime Travels are not liable for the acts, errors, omissions, representations, warranties, breaches or negligence of any such suppliers or for any personal injuries, death, property damage, or other damages or expenses resulting therefrom. Rideinsta has no liability and will make no refund in the event of any delay, cancellation, overbooking, strike, force majeure or other causes beyond their direct control, and they have no responsibility for any additional expense, omissions, delays, re-routing or acts of any government or authority.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>The security deposit will be refunded only after checking the damages and if any damage is found, it will be deducted from the deposit.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Prior to taking any vehicle, the user must document any pre-existing damage, and have the vendor acknowledge it as well. In case of any concerns, the user may take photos at the start of the reservation and mail it to care@Anytime Travels.com. Otherwise, the user may be held liable for any damage reported after the reservation.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#26" class="accordion-button collapsed" data-bs-toggle="collapse">26.Fasttag</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="26" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Toll Tax amount is gorvment madatry fasttag all tolls so that all vhicles are mandate 500 minimum applicable amount paybale to member on advance and after trip completed all details send to members mail and due amount return with securty deposit if extra maount of toll charges so deduct securty deposit so this services charges 10% all members.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t27" class="accordion-button collapsed" data-bs-toggle="collapse">27.Legal Disputes</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t27" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>In case of any legal dispute or conflict between Anytime Travels and its users arising from the services of Anytime Travels, the sole and exclusive jurisdiction lies with the courts of Chhattisgarh, India. The user is liable to pay Anytime Travels’s reasonable attorney fees and bear the cost of legal proceedings relating to this agreement, including appeals.
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Vehicle rental charges are applicable on an hourly as well as daily basis. The minimum booking period is 24 hours.<br> <b>Anytime Travels rental charges are divided into following categories:
                                                                </b>
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Peak Season Rates: Applicable on festivals, extended weekends etc. For details, refer our calendar. b. Normal Rates: Applicable on all other dates apart from peak season defined dates.
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>All charges are inclusive of Service Tax.
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels retains the rights to change rental rates and peak season dates at any point of time.
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Penalties: List of penalties that can be levied on the user, if Anytime Travels rules are violated:<br>Late Return -   Check individual Terms and Conditions of the vendor displayed below the vehicles Key lost / not returned at end of ride -  Full cost to be borne by the user<br>
                                                                Vehicle Towing -   No cost if caused by vehicle failure. / Full cost if caused by user negligence.<br>
                                                                Damage to vehicle caused by accident -  Full cost to be borne by the user<br>
                                                                Loss of any other accessories -  Full cost to be borne by the user.
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels collects following information from its users when they sign up on its website or smartphone based applications:
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels collects following information from its users during the rental period:
                                                                </li>

                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t28" class="accordion-button collapsed" data-bs-toggle="collapse">28.Location</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t28" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>All vehicles of Anytime Travels have GPS tracking devices installed in order to ensure the safety of the passengers and the vehicle. Anytime Travels tracks the real time location of all its vehicles. Anytime Travels will not publically divulge any of this information. However, Anytime Travels may share this information with the police or similar concerned authorities in the event of an accident or mishap. Anytime Travels also reserves the right to share any information pertaining to the location of the vehicle with insurance companies in the event of any damage/accident claim or theft.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t29" class="accordion-button collapsed" data-bs-toggle="collapse">29.Vehicle Use Data</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t29" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels collects and monitors data related to vehicle use in order to prevent misuse, like over speeding etc., and theft of the vehicle.
                                                                </li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels reserves the right to access user’s driver record and vehicle history from all the Departments of Vehicles, Registry of Vehicles, automobile mechanics and other relevant authorities.
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t30" class="accordion-button collapsed" data-bs-toggle="collapse">30. General:</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t30" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Anytime Travels Services Private Limited is a company incorporated under the laws of India, with its registered office at KH. NO. 99/203; YASH SADAN; BEHIND CHURCH; RAWATPURA COLONY; RAIPUR; Raipur; Chhattisgarh; 492001; India, and having CIN: U60200CT2019PTC009256. Certificate No- DIPP38933</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t31" class="accordion-button collapsed" data-bs-toggle="collapse">31. Persons Permitted to Drive Vehicles:</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t31" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Allowed to drive Anytime Travels vehicles of Member Agreement. If Member booking the ride must ensure that any other person having effective driving license drives Anytime Travels vehicles so informed every details before pickup vehicle.Transporting more passengers than the prescribed seating capacity of the vehicle by manufacturer of the vehicle.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t32" class="accordion-button collapsed" data-bs-toggle="collapse">32. Reserving ApniCar Vehicles:</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t32" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Member must co-operate with the representative of Anytime Travels in taking a photo or Video of Vehicle along with Member, which is meant for safety of Member and record purposes of Anytime Travels.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t33" class="accordion-button collapsed" data-bs-toggle="collapse">33. Handover ApniCar Vehicles :</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t33" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Member are responsblity check all points of Handover checklist and agreement like Battry, Ligth, Horn, Wiper, Brecks, Tolls, Air Tyres, Music, key lock sesytym, AC, Oil, Coolent, etc. Check fuel RNG or Leval Point maitain same on condition if fuel low so that cahrges apply as per fuel cost.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t34" class="accordion-button collapsed" data-bs-toggle="collapse">34. If You wish to extend a reservation, You may do so only if following conditions are fulfilled:</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t34" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span> the online payment for the extension has been made and successfully receipt by Anytime Travels; and</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>the Vehicle is available for use for the extension period (for example, it is not reserved by another Member)</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>the request to extend is completed prior to the scheduled expiration time of Your existing reservation.</li>
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>In case, any of the above conditions are missing after the expiry of the booking (initial or immediate prior) then You will be deemed to possess the vehicle without authorization and must hand over the Vehicle to Anytime Travels’s parking or its representative without fail/ delay. A delay beyond one hour from the expected handover time of vehicle or after the expiry of booking as the case may be, will be making You the guilty of breach of trust and Your involvement in theft of Vehicle would be presumed without any doubt.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t35" class="accordion-button collapsed" data-bs-toggle="collapse">35. Excess KM:</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t35" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>If vehicles after free km Excess KM Driven rates as per maintenance modal of type like Hatchback, Sedan, SUV MUV @ 3Rs up to 7Rs.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="accordion-item mt-3">
                                            <div class="accordion-header">
                                                <a href="#t36" class="accordion-button collapsed" data-bs-toggle="collapse">36. Safety :</a>
                                            </div>
                                            <div class="accordion-collapse collapse" id="t36" data-bs-parent="#iv_ft_accordion">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <ul class="iv_ft_list">
                                                                <li><span class="me-2"><i class="fa-solid fa-check"></i></span>Member responsibility Seatbelt proper maintaining and focus on relevent drive like own vehicles.</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
                                    </div>
                                </div>
            </div>
            </div>
        </div>
    </div>
</section>
@endsection