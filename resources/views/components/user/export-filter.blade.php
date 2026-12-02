                <div class="flex flex-col gap-1.5 mb-4">
                    <label class="text-xs font-semibold text-slate-600">Role</label>
                    <select name="role" class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px]">
                        <option value="">Semua Role</option>
                        @foreach ($roles as $roleOption)
                            <option value="{{ $roleOption->slug }}">{{ $roleOption->name }} ({{ $roleOption->slug }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-1.5 mb-4">
                    <label class="text-xs font-semibold text-slate-600">Status</label>
                    <select name="status" class="w-full h-10 border border-slate-200 rounded-xl px-3 text-[13px]">
                        <option value="">Semua Status</option>
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>