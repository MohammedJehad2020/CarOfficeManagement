        <td class="text-end">
            <div class="card-toolbar p-4">
                <!--begin::Menu-->
                <button type="button" class="btn btn-sm btn-icon btn-color-primary btn-active-light-primary"
                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                    <!--begin::Svg Icon | path: icons/duotune/general/gen024.svg-->
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path opacity="0.5" d="M3.46447 20.5355C4.92893 22 7.28595 22 12 22C16.714 22 19.0711 22 20.5355 20.5355C22 19.0711 22 16.714 22 12C22 7.28595 22 4.92893 20.5355 3.46447C19.0711 2 16.714 2 12 2C7.28595 2 4.92893 2 3.46447 3.46447C2 4.92893 2 7.28595 2 12C2 16.714 2 19.0711 3.46447 20.5355Z" fill="#a6a7ab"></path> <path d="M8 13C8.55228 13 9 12.5523 9 12C9 11.4477 8.55228 11 8 11C7.44772 11 7 11.4477 7 12C7 12.5523 7.44772 13 8 13Z" fill="#a6a7ab"></path> <path d="M12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12C11 12.5523 11.4477 13 12 13Z" fill="#a6a7ab"></path> <path d="M16 13C16.5523 13 17 12.5523 17 12C17 11.4477 16.5523 11 16 11C15.4477 11 15 11.4477 15 12C15 12.5523 15.4477 13 16 13Z" fill="#a6a7ab"></path> </g></svg>
                    <!--end::Svg Icon-->
                </button>
                <!--begin::Menu 2-->
                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-bold w-200px"
                    data-kt-menu="true" style="">

                    <!--begin::Menu item-->
                    <div class="menu-item px-3 p-3">
                        <a href="javascript:void(0)" onclick="editOrder('{{ $id }}')" class="menu-link px-3">
                            <!--begin::Svg Icon | path: icons/duotune/art/art005.svg-->
                            <span class="svg-icon svg-icon-3 p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3"
                                        d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z"
                                        fill="black"></path>
                                    <path
                                        d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z"
                                        fill="black"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->{{ t('Edit') }}
                        </a>
                    </div>
                    <!--end::Menu item-->
                    <!--begin::Menu item-->
                    <div class="menu-item px-3">
                        <a href="{{ route('orders.show', $id) }}" class="menu-link px-3"><i class="fonticon-view p-2"></i>{{ t('Show') }}</a>
                    </div>
                    <!--end::Menu item-->
                    <!--begin::Menu item-->
                    <div class="menu-item px-3">
                        <a href="javascript:void(0)" onclick="DeleteItem('{{ $id }}')" class="menu-link px-3">
                            <!--begin::Svg Icon | path: icons/duotune/general/gen027.svg-->
                            <span class="svg-icon svg-icon-3 p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z"
                                        fill="black"></path>
                                    <path opacity="0.5"
                                        d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z"
                                        fill="black"></path>
                                    <path opacity="0.5"
                                        d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z"
                                        fill="black"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->{{ t('Delete') }}
                        </a>
                    </div>
                    <!--end::Menu item-->
                    <!--begin::Menu item-->
                    @if ($has_invoice == 'true')
                        <div class="menu-item px-3">
                            <a href="{{ route('orders.invoice', $id) }}" class="menu-link px-3">
                                
                                <!--begin::Svg Icon | path: assets/media/icons/duotune/files/fil021.svg-->
                                <span class="svg-icon svg-icon-muted svg-icon-1hx p-2">
                                    <svg fill="#afacac" version="1.1" id="Capa_1" xmlns="http://www.w3.org/2000/svg"
                                        xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 412.605 412.605"
                                        xml:space="preserve" stroke="#afacac">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                        </g>
                                        <g id="SVGRepo_iconCarrier">
                                            <g>
                                                <g>
                                                    <path
                                                        d="M390.91,94.277h-64.25v-72.23c0-9.496-7.697-17.193-17.191-17.193H103.138c-9.495,0-17.192,7.697-17.192,17.193v72.23 h-64.25C9.713,94.277,0,103.99,0,115.972v159.834c0,11.981,9.713,21.696,21.696,21.696h20.655 c11.982,0,21.696-9.715,21.696-21.696v-30.853h21.899v145.605c0,9.496,7.697,17.193,17.192,17.193h206.331 c9.494,0,17.191-7.697,17.191-17.193V244.953h21.898v30.853c0,11.981,9.713,21.696,21.697,21.696h20.654 c11.982,0,21.695-9.715,21.695-21.696V115.972C412.605,103.99,402.893,94.277,390.91,94.277z M120.33,39.238h171.945v55.039 H120.33V39.238z M292.275,373.367H120.33V244.953h171.945V373.367L292.275,373.367z">
                                                    </path>
                                                    <path
                                                        d="M160.018,287.429h92.57c5.992,0,10.848-4.856,10.848-10.849c0-5.99-4.855-10.848-10.848-10.848h-92.57 c-5.991,0-10.848,4.857-10.848,10.848C149.17,282.572,154.027,287.429,160.018,287.429z">
                                                    </path>
                                                    <path
                                                        d="M252.588,318.527h-92.57c-5.991,0-10.848,4.856-10.848,10.848c0,5.99,4.857,10.849,10.848,10.849h92.57 c5.992,0,10.848-4.856,10.848-10.849C263.436,323.384,258.58,318.527,252.588,318.527z">
                                                    </path>
                                                </g>
                                            </g>
                                        </g>
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                                {{ t('Show Invoice') }}
                            </a>
                        </div>
                    @endif
                    <!--end::Menu item-->
                    <!--begin::Menu separator-->
                    <div class="separator mt-3 opacity-75"></div>
                </div>
                <!--end::Menu 2-->
                <!--end::Menu-->
            </div>
        </td>
