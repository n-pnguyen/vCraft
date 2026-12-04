@csrf
@isset($certificate) @method('PUT') @endisset
<label class="profile-field">Tên chứng nhận
    <input name="title" value="{{ old('title', $certificate->title ?? '') }}" maxlength="200" required>
    @error('title')<span class="profile-field__error">{{ $message }}</span>@enderror
</label>
<label class="profile-field">Nơi cấp
    <input name="issuer" value="{{ old('issuer', $certificate->issuer ?? '') }}" maxlength="200">
    @error('issuer')<span class="profile-field__error">{{ $message }}</span>@enderror
</label>
<label class="profile-field">Ngày cấp
    <input type="date" name="issued_on" value="{{ old('issued_on', isset($certificate) && $certificate->issued_on ? $certificate->issued_on->format('Y-m-d') : '') }}" max="{{ now()->format('Y-m-d') }}">
    @error('issued_on')<span class="profile-field__error">{{ $message }}</span>@enderror
</label>
<label class="profile-field">Tệp PDF hoặc ảnh {{ isset($certificate) ? '(để trống nếu giữ tệp cũ)' : '' }}
    <input type="file" name="file" accept="application/pdf,image/jpeg,image/png,image/webp" @required(!isset($certificate))>
    <span class="profile-help">Dung lượng tối đa 5 MB.</span>
    @error('file')<span class="profile-field__error">{{ $message }}</span>@enderror
</label>
<div class="profile-form__actions"><button class="btn" type="submit">Lưu chứng nhận</button><a class="btn btn--outline" href="{{ route('artisan.certificates.index') }}">Hủy</a></div>
