// T07, GT 4.5: upload nhiều ảnh bằng XHR để theo dõi tiến trình.
export function initializeImageUploads() {
  document.querySelectorAll('[data-image-upload]').forEach((form) => {
    const input = form.querySelector('[data-image-input]');
    const preview = form.querySelector('[data-image-preview]');
    const progress = form.querySelector('[data-image-progress]');
    const gallery = form.querySelector('[data-image-gallery]');
    const errors = form.querySelector('[data-image-errors]');

    if (!input || !preview || !progress) return;

    let selectedFiles = [];
    let previewUrls = [];
    progress.hidden = true;

    const showError = (message = '') => {
      if (errors) errors.textContent = message;
    };

    const renderPreview = () => {
      previewUrls.forEach((url) => URL.revokeObjectURL(url));
      previewUrls = [];
      preview.replaceChildren();

      selectedFiles.forEach((file, index) => {
        const item = document.createElement('div');
        item.className = 'upload-preview__item';

        const url = URL.createObjectURL(file);
        previewUrls.push(url);

        const image = document.createElement('img');
        image.className = 'upload-preview__image';
        image.src = url;
        image.alt = file.name;

        const remove = document.createElement('button');
        remove.className = 'btn btn--outline upload-preview__remove';
        remove.type = 'button';
        remove.textContent = 'Xóa';
        remove.setAttribute('aria-label', `Xóa ảnh ${file.name}`);
        remove.addEventListener('click', () => {
          selectedFiles.splice(index, 1);
          renderPreview();
        });

        item.append(image, remove);
        preview.append(item);
      });
    };

    input.addEventListener('change', () => {
      selectedFiles = Array.from(input.files || []).slice(0, 20);
      showError(input.files?.length > 20 ? 'Mỗi lần chỉ được chọn tối đa 20 ảnh.' : '');
      renderPreview();
    });

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      showError();

      if (selectedFiles.length === 0) {
        showError('Vui lòng chọn ít nhất một ảnh.');
        return;
      }

      const formData = new FormData(form);
      formData.delete(input.name);
      selectedFiles.forEach((file) => formData.append('images[]', file));

      const xhr = new XMLHttpRequest();
      xhr.open('POST', form.dataset.uploadUrl || form.action);
      xhr.setRequestHeader('Accept', 'application/json');

      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
      if (csrfToken) xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);

      progress.hidden = false;
      progress.value = 0;

      xhr.upload.addEventListener('progress', (uploadEvent) => {
        if (uploadEvent.lengthComputable) {
          progress.value = Math.round((uploadEvent.loaded / uploadEvent.total) * 100);
        }
      });

      xhr.addEventListener('load', () => {
        let response = {};
        try {
          response = JSON.parse(xhr.responseText);
        } catch {
          showError('Phản hồi từ máy chủ không hợp lệ.');
          return;
        }

        if (xhr.status !== 201) {
          const firstValidationError = Object.values(response.errors || {}).flat()[0];
          showError(firstValidationError || response.message || 'Không thể tải ảnh lên.');
          return;
        }

        response.data.forEach((storedImage) => {
          if (!gallery) return;
          const image = document.createElement('img');
          image.src = storedImage.thumb;
          image.alt = storedImage.alt;
          image.loading = 'lazy';
          gallery.append(image);
        });

        selectedFiles = [];
        input.value = '';
        renderPreview();
        form.dispatchEvent(new CustomEvent('images:stored', { detail: response.data }));
      });

      xhr.addEventListener('error', () => showError('Mất kết nối khi tải ảnh. Vui lòng thử lại.'));
      xhr.addEventListener('loadend', () => {
        progress.hidden = true;
      });
      xhr.send(formData);
    });
  });
}

document.addEventListener('DOMContentLoaded', initializeImageUploads);
