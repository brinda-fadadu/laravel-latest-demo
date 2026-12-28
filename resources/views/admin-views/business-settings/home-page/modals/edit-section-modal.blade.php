<!-- Edit Section Modal - Enhanced UI -->
<div class="modal fade" id="editSectionModal" tabindex="-1" aria-labelledby="editSectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSectionModalLabel">
                    {{ translate('edit') }} {{ translate('section') }}
                </h5>
                <button type="button" class="btn edit-section-close-btn" data-bs-dismiss="modal" aria-label="Close" onClick="$('#editSectionModal').modal('hide');">
                    <i class="tio-clear"></i>
                </button>
            </div>
            <div class="modal-body px-4 py-4">
                <form id="editSectionForm" action="{{ route('admin.business-settings.home-page.update-home-section') }}" method="POST">
                    @csrf
                    @method('POST')
                    <input type="hidden" id="editSectionId" name="section_id" value="">

                    <div class="mb-4">
                        <label for="editSectionType" class="form-label">
                            Template <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="editSectionType" name="template" required>
                            <option value="" disabled>Select section type...</option>
                            @foreach($templates as $key => $template)
                                <option value="{{ $key }}"
                                        data-template="{{ $template['template'] ?? '' }}"
                                        data-name="{{ $template['name'] ?? ucfirst(str_replace('_', ' ', $key)) }}">
                                    {{ $template['name'] ?? ucfirst(str_replace('_', ' ', $key)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="editSectionName" class="form-label">
                            {{ translate('section') }} {{ translate('name') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control"
                               id="editSectionName"
                               name="section_name"
                               placeholder="Enter section name..."
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="editSectionDescription" class="form-label">
                            {{ translate('description') }}
                        </label>
                        <textarea class="form-control"
                                  id="editSectionDescription"
                                  name="section_description"
                                  rows="4"
                                  placeholder="Enter section description..."
                                  style="resize: vertical; min-height: 88px;"></textarea>
                        <small class="edit-section-helper">Optional: Add a brief description of this section.</small>
                    </div>

                    <div class="mb-4">
                        <div class="form-check p-0">
                            <div class="edit-section-checkbox-wrap d-flex align-items-center gap-3">
                                <input class="form-check-input flex-shrink-0"
                                       type="checkbox"
                                       id="editSectionEnabled"
                                       name="is_enabled"
                                       value="1"
                                       style="width: 20px; height: 20px; margin: 0; cursor: pointer;">
                                <label class="form-check-label mb-0 fw-medium cursor-pointer flex-grow-1" for="editSectionEnabled" style="cursor: pointer;">
                                    Enable this section
                                </label>
                            </div>
                            <small class="edit-section-helper">Uncheck to disable this section.</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end edit-section-footer">
                        <button type="button" class="btn btn-cancel-edit" data-bs-dismiss="modal" onClick="$('#editSectionModal').modal('hide');">
                            {{ translate('cancel') }}
                        </button>
                        <button type="submit" class="btn btn-update-section">
                            {{ translate('update') }} {{ translate('section') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editSectionModal = document.getElementById('editSectionModal');
            const editSectionForm = document.getElementById('editSectionForm');
            
            // Ensure Bootstrap modal is initialized
            if (editSectionModal && typeof bootstrap !== 'undefined') {
                const modalInstance = new bootstrap.Modal(editSectionModal);
            }
            
            // Reset form when modal is hidden
            if (editSectionModal) {
                editSectionModal.addEventListener('hidden.bs.modal', function () {
                    if (editSectionForm) {
                        editSectionForm.reset();
                        const submitBtn = editSectionForm.querySelector('button[type="submit"]');
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '{{ translate("update") }} {{ translate("section") }}';
                        }
                    }
                });
            }
            
            if (editSectionForm) {
                editSectionForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Get form values
                    const sectionId = document.getElementById('editSectionId').value;
                    const sectionType = document.getElementById('editSectionType').value;
                    const sectionName = document.getElementById('editSectionName').value;
                    const sectionDescription = document.getElementById('editSectionDescription').value;
                    const isEnabled = document.getElementById('editSectionEnabled').checked;
                    
                    // Validate
                    if (!sectionId || !sectionType || !sectionName) {
                        toastr.error('Please fill in all required fields');
                        return;
                    }
                    
                    // Show loading state
                    const submitBtn = editSectionForm.querySelector('button[type="submit"]');
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
                    
                    // Submit form programmatically
                    editSectionForm.action = '{{ route("admin.business-settings.home-page.update-home-section") }}';
                    editSectionForm.method = 'POST';
                    editSectionForm.submit();
                });
            }
        });
    </script>
@endpush