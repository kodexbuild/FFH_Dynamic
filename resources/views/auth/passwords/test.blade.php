<body>
    
    <div class="page-loader bg-background fixed inset-0 z-[100] flex items-center justify-center transition-opacity">
        <div class="loader-spinner !w-14"></div>
    </div>
    <div class="relative h-screen lg:overflow-hidden bg-primary bg-noise xl:bg-background xl:bg-none before:hidden before:xl:block before:content-[''] before:w-[57%] before:-mt-[28%] before:-mb-[16%] before:-ml-[12%] before:absolute before:inset-y-0 before:left-0 before:transform before:rotate-[6deg] before:bg-primary/[.95] before:bg-noise before:rounded-[35%] after:hidden after:xl:block after:content-[''] after:w-[57%] after:-mt-[28%] after:-mb-[16%] after:-ml-[12%] after:absolute after:inset-y-0 after:left-0 after:transform after:rotate-[6deg] after:border after:bg-accent after:bg-cover after:blur-xl after:rounded-[35%] after:border-[20px] after:border-primary">
        <div class="p-3 sm:px-8 relative h-full before:hidden before:xl:block before:w-[57%] before:-mt-[20%] before:-mb-[13%] before:-ml-[12%] before:absolute before:inset-y-0 before:left-0 before:transform before:rotate-[-6deg] before:bg-primary/40 before:bg-noise before:border before:border-primary/50 before:opacity-60 before:rounded-[20%]">
            <div class="container relative z-10 mx-auto sm:px-20">
                <div class="block grid-cols-2 gap-4 xl:grid">
                    <!-- BEGIN: Register Info -->
                    <div class="hidden min-h-screen flex-col xl:flex">
                        <a class="flex items-center pt-10" href="#">
                            <img class="w-6" src="{{ asset ('dist/images/logo.svg')}}" alt="Midone - Tailwind Admin Dashboard Template">
                            <span class="ml-3 text-xl font-medium text-white">
                                <span class="font-light opacity-70"></span>
                            </span>
                        </a>
                        <div class="my-auto">
                            <img class="-mt-16 w-1/2" src="{{ asset ('dist/images/illustration.svg')}}" alt="Midone - Tailwind Admin Dashboard Template">
                            <div class="mt-10 text-4xl font-medium leading-tight text-white">
                                 A few more clicks to reset your password 
                            </div>
                            <div class="mt-5 text-lg text-white opacity-70">
                               
                            </div>
                        </div>
                    </div>
                    <!-- END: Register Info -->
                    <!-- BEGIN: Register Form -->
                    
                    <div class="my-10 flex h-screen py-5 xl:my-0 xl:h-auto xl:py-0">
                        <div class="box relative p-5 before:absolute before:inset-0 before:mx-3 before:-mb-3 before:border before:border-foreground/10 before:bg-background/30 before:shadow-[0px_3px_5px_#0000000b] before:z-[-1] before:rounded-xl after:absolute after:inset-0 after:border after:border-foreground/10 after:bg-background after:shadow-[0px_3px_5px_#0000000b] after:rounded-xl after:z-[-1] after:backdrop-blur-md mx-auto my-auto w-full px-5 py-8 sm:w-3/4 sm:px-8 lg:w-2/4 xl:ml-24 xl:w-auto xl:p-0 xl:before:hidden xl:after:hidden">
                            <form action="{{route('password.email')}}" method="post">
                                {{csrf_field()}}
                            <h2 class="text-center text-2xl font-semibold xl:text-left xl:text-3xl">
                                Reset password
                            </h2>
                            <div class="mt-2 text-center opacity-70 xl:hidden">
                                A few more clicks to reset your password 
                            </div>
                            <div class="mt-8 flex flex-col gap-5">
                               
                                
                                
                                <input class="h-10 w-full rounded-md border bg-background ring-offset-background file:border-0 file:bg-transparent file:font-medium file:text-foreground placeholder:text-foreground/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-foreground/5 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 box block min-w-full px-5 py-6 xl:min-w-[28rem]" type="text" placeholder="Email" name="email" value="{{old('email')}}">
                                @if ($errors->has('email'))
             <span class="text-danger">{{ $errors->first('email') }}</span>
                                @endif
                                </div>
                                <br/>
                              
                            <div class="mt-5 text-center xl:mt-10 xl:text-left">
                                <button class="cursor-pointer inline-flex border items-center justify-center gap-2 whitespace-nowrap rounded-lg text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 bg-(--color)/20 border-(--color)/60 text-(--color) hover:bg-(--color)/5 [--color:var(--color-primary)] h-10 box w-full px-4 py-5">
                                    Submit
                                </button>
                               
                            </div>
                            </form>
                        </div>
                    </div>
                    <!-- END: Register Form -->
                </div>
            </div>
        </div>
    </div>
    
    @endsection
</body>


</html>