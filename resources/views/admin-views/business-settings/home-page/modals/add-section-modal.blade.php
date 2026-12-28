<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1" aria-labelledby="addSectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border: none; border-radius: 12px; overflow: hidden;">
            <div class="modal-header" style="background: white; border-bottom: 1px solid #d2d2d7; padding: 20px 24px;">
                <h5 class="modal-title" id="addSectionModalLabel" style="font-size: 17px; font-weight: 600; color: #1d1d1f;">Add Section</h5>
                <button type="button" onClick="$('#addSectionModal').modal('hide');" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.5;"></button>
            </div>
            <div class="modal-body" style="background: white; padding: 24px;">
                <form id="addSectionForm" action="{{ route('admin.business-settings.home-page.save-home-section') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="sectionType" class="form-label" style="font-size: 13px; font-weight: 500; color: #1d1d1f; margin-bottom: 8px;">
                            Template <span style="color: #ff3b30;">*</span>
                        </label>
                        <select class="form-select" id="sectionType" name="template" required 
                                style="padding: 10px 12px; border: 1px solid #d2d2d7; border-radius: 6px; font-size: 14px; color: #1d1d1f; background-color: #f5f5f7;">
                            <option value="" selected disabled>Select section type...</option>
                            @foreach($templates as $key => $template)
                                <option value="{{ $key }}" 
                                        data-template="{{ $template['template'] ?? '' }}"
                                        data-name="{{ $template['name'] ?? ucfirst(str_replace('_', ' ', $key)) }}">
                                    {{ $template['name'] ?? ucfirst(str_replace('_', ' ', $key)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="sectionName" class="form-label" style="font-size: 13px; font-weight: 500; color: #1d1d1f; margin-bottom: 8px;">
                            Section Name <span style="color: #ff3b30;">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="sectionName" 
                            name="section_name" 
                            placeholder="Enter section name..."
                            required
                            style="padding: 10px 12px; border: 1px solid #d2d2d7; border-radius: 6px; font-size: 14px; color: #1d1d1f; background-color: #f5f5f7;"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="sectionDescription" class="form-label" style="font-size: 13px; font-weight: 500; color: #1d1d1f; margin-bottom: 8px;">
                            Description
                        </label>
                        <textarea 
                            class="form-control" 
                            id="sectionDescription" 
                            name="section_description" 
                            rows="4"
                            placeholder="Enter section description..."
                            style="padding: 10px 12px; border: 1px solid #d2d2d7; border-radius: 6px; resize: vertical; font-size: 14px; color: #1d1d1f; background-color: #f5f5f7;"
                        ></textarea>
                        <small style="font-size: 11px; color: #86868b; margin-top: 4px; display: block;">Optional: Add a brief description of this section</small>
                    </div>

                    <div class="mb-4">
                        <div class="form-check" style="padding-left: 0;">
                            <div style="display: flex; align-items: center; gap: 12px; padding: 12px; background-color: #f5f5f7; border-radius: 6px; border: 1px solid #d2d2d7;">
                                <input 
                                    class="form-check-input" 
                                    type="checkbox" 
                                    id="sectionEnabled" 
                                    name="is_enabled" 
                                    value="1" 
                                    checked
                                    style="width: 18px; height: 18px; margin: 0; border: 2px solid #d2d2d7; border-radius: 4px;"
                                >
                                <label class="form-check-label" for="sectionEnabled" style="font-size: 14px; font-weight: 500; color: #1d1d1f; margin: 0; cursor: pointer;margin-left: 20px;">
                                    Enable this section
                                </label>
                            </div>
                            <small style="font-size: 11px; color: #86868b; margin-top: 4px; display: block;">Uncheck to create the section as disabled</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4" style="padding-top: 16px; border-top: 1px solid #d2d2d7;">
                        <button type="button" class="btn" data-bs-dismiss="modal" onClick="$('#addSectionModal').modal('hide');"
                                style="padding: 8px 20px; border-radius: 6px; border: 1px solid #d2d2d7; background: white; color: #1d1d1f; font-size: 13px; font-weight: 500;">
                            Cancel
                        </button>
                        <button type="submit" class="btn" 
                                style="padding: 8px 20px; border-radius: 6px; background: #0066cc; border: 1px solid #0066cc; color: white; font-size: 13px; font-weight: 500;">
                            Add Section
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
            const addSectionForm = document.getElementById('addSectionForm');
            
            if (addSectionForm) {
                addSectionForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Get form values
                    const sectionType = document.getElementById('sectionType').value;
                    const sectionName = document.getElementById('sectionName').value;
                    const sectionDescription = document.getElementById('sectionDescription').value;
                    const isEnabled = document.getElementById('sectionEnabled').checked;
                    
                    // Validate
                    if (!sectionType || !sectionName) {
                        toastr.error('Please fill in all required fields');
                        return;
                    }
                    
                    // Show loading state
                    const submitBtn = addSectionForm.querySelector('button[type="submit"]');
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Adding...';
                    
                    // Submit form programmatically
                    addSectionForm.action = '{{ route("admin.business-settings.home-page.save-home-section") }}';
                    addSectionForm.method = 'POST';
                    addSectionForm.submit();
                });
            }

            function switchContent(tab) {
                const tabs = document.querySelectorAll('.tab-content');
                tabs.forEach(t => t.style.display = 'none');
                document.getElementById(tab).style.display = 'block';
            }
        });
    </script>
@endpush