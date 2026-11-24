           <section class="flex flex-col gap-5">
               <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                   <div class="flex items-center gap-2">
                       <i class="ri-user-line text-blue-700 text-[22px]"></i>
                       <h2 class="text-[16px] font-bold text-slate-900 tracking-tight">A. Informasi Akun</h2>
                   </div>
                   <span class="text-[12px] text-slate-500 font-medium">* Wajib diisi</span>
               </div>

               <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                   <!-- Nama Lengkap -->
                   <div>
                       <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="namaUser">
                           Nama Lengkap <span class="text-red-600">*</span>
                       </label>
                       <div class="relative">
                           <input
                               class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('name') border-red-400 @enderror"
                               id="namaUser" name="name" type="text" required
                               placeholder="Contoh: Ahmad Fauzi, S.Kom" value="{{ old('name', $formUser?->name) }}">
                           <i
                               class="ri-user-3-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                       </div>
                       @error('name')
                           <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                       @else
                           <span class="text-[11px] text-slate-500 mt-1 block">Nama lengkap pengguna.</span>
                       @enderror
                   </div>

                   <!-- Kode User -->
                   <div>
                       <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="kodeUser">
                           Kode User <span class="text-red-600">*</span>
                       </label>
                       <div class="relative">
                           <input
                               class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('code_user') border-red-400 @enderror"
                               id="kodeUser" name="code_user" type="text" required placeholder="Contoh: 2024001"
                               value="{{ old('code_user', $formUser?->code_user) }}">
                           <i
                               class="ri-hashtag text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                       </div>
                       @error('code_user')
                           <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                       @else
                           <span class="text-[11px] text-slate-500 mt-1 block">Kode unik internal pengguna.</span>
                       @enderror
                   </div>

                   <!-- Username -->
                   <div>
                       <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="username">
                           Username <span class="text-red-600">*</span>
                       </label>
                       <div class="relative">
                           <input
                               class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('username') border-red-400 @enderror"
                               id="username" name="username" type="text" required readonly
                               placeholder="Contoh: ahmad.fauzi" value="{{ old('username', $formUser?->username) }}">
                           <i
                               class="ri-id-card-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                       </div>
                       @error('username')
                           <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                       @else
                           <span class="text-[11px] text-slate-500 mt-1 block">Username untuk login (tanpa spasi).</span>
                       @enderror
                   </div>

                   <!-- Email -->
                   <div>
                       <label class="block text-[13px] font-semibold text-slate-900 mb-1.5" for="email">
                           Email <span class="text-red-600">*</span>
                       </label>
                       <div class="relative">
                           <input
                               class="w-full h-10 pl-9 pr-3.5 bg-white border border-slate-200 rounded-xl text-[13px] text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition-all @error('email') border-red-400 @enderror"
                               id="email" name="email" type="email" required
                               placeholder="Contoh: ahmad.fauzi@kampus.ac.id"
                               value="{{ old('email', $formUser?->email) }}">
                           <i
                               class="ri-mail-line text-[18px] text-slate-500 absolute left-3 top-1/2 -translate-y-1/2"></i>
                       </div>
                       @error('email')
                           <span class="text-[11px] text-red-600 mt-1 block">{{ $message }}</span>
                       @else
                           <span class="text-[11px] text-slate-500 mt-1 block">Email aktif untuk notifikasi & login.</span>
                       @enderror
                   </div>
               </div>

               <!-- Info Password -->
               <div class="bg-yellow-500   rounded-xl p-3.5 flex items-start gap-3">
                   <i class="ri-lock-password-line text-white mt-0.5"></i>
                   <div class="text-[12px] text-white leading-relaxed">
                       <strong class="font-semibold block mb-0.5">Password Akun</strong>
                       @if ($isEdit)
                           Password tidak dapat diubah dari halaman ini. Gunakan fitur <strong>Reset Password</strong>
                           pada halaman detail pengguna.
                       @else
                           Password akan dibuat otomatis oleh sistem. Pengguna akan diminta mengganti password saat
                           login pertama.
                       @endif
                   </div>
               </div>
           </section>



