// import axios from 'axios';
// import * as bootstrap from 'bootstrap';

// document.addEventListener('click', function (e) {
//   if (e.target.id !== 'btnAddProduct') return;

//   const modalEl = document.getElementById('largeModal');
//   const form = document.getElementById('addProductForm');

//   if (!modalEl || !form) return;

//   const modal = new bootstrap.Modal(modalEl);
//   form.reset();
//   modal.show();

//   form.onsubmit = async function (ev) {
//     ev.preventDefault();

//     const formData = new FormData(form);

//     try {
//       const res = await axios.post('/products', formData);
//       modal.hide();
//       window.location.reload();
//     } catch (err) {
//       alert(err.response?.data?.message || 'Something went wrong');
//     }
//   };
// });

// updated code
import axios from 'axios';
import * as bootstrap from 'bootstrap';
import Dropzone from 'dropzone';
Dropzone.autoDiscover = false;

let productImageDropzone = null;

document.addEventListener('DOMContentLoaded', () => {
  const modalEl = document.getElementById('largeModal');
  const form = document.getElementById('addProductForm');
  const addBtn = document.getElementById('btnAddProduct');

  if (!modalEl || !form || !addBtn) return;

  const modal = new bootstrap.Modal(modalEl);

  // open modal
  addBtn.addEventListener('click', e => {
    e.preventDefault();
    form.reset();
    form.dataset.image = '';
    modal.show();
  });

  // ajax submit code
  form.addEventListener('submit', async e => {
    e.preventDefault();

    const formData = new FormData(form);
    // attaching image data to add product form
    if (form.dataset.image) {
      formData.append('image', form.dataset.image);
    }
    try {
      await axios.post('/product/add', formData, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      });

      modal.hide();
      window.location.reload();
    } catch (error) {
      alert(error.response?.data?.message || 'Something went wrong');
    }
  });

  // image drozone code
  const dropzoneForm = document.getElementById('productImageDropzone');
  if (!dropzoneForm) return;

  productImageDropzone = new Dropzone('#productImageDropzone', {
    url: '/product/upload-image',
    paramName: 'image',
    maxFiles: 1,
    maxFilesize: 2,
    acceptedFiles: 'image/*',
    addRemoveLinks: true,
    clickable: true,
    autoProcessQueue: true,

    thumbnailWidth: 600,
    thumbnailHeight: 400,
    // clickable: ['#productImageDropzone', '#productImageDropzone.dz-clickable'],

    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    init() {
      this.on('success', (file, response) => {
        document.getElementById('addProductForm').dataset.image = response.path;
      });
      this.on('removedfile', () => {
        document.getElementById('addProductForm').dataset.image = '';
      });
      // for removal of tick and cross symbol
      this.on('addedfile', function (file) {
        const preview = file.previewElement;
        preview.querySelector('.dz-success-mark')?.remove();
        preview.querySelector('.dz-error-mark')?.remove();
      });
    }
  });
});
