
import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import { DataTable } from 'simple-datatables';

window.Alpine = Alpine;
window.Swal = Swal;

Alpine.data('nav', () => ({
	open: false,
}));

document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('[data-datatable]').forEach((table) => {
		if (! table._datatable) {
			table._datatable = new DataTable(table, {
				searchable: true,
				fixedHeight: false,
				perPage: 10,
			});
		}
	});

	document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
		form.addEventListener('submit', (event) => {
			event.preventDefault();

			Swal.fire({
				title: 'Delete this item?',
				text: 'This action cannot be undone.',
				icon: 'warning',
				showCancelButton: true,
				confirmButtonText: 'Yes, delete it',
				cancelButtonText: 'Cancel',
			}).then((result) => {
				if (result.isConfirmed) {
					form.submit();
				}
			});
		});
	});
});

Alpine.start();
