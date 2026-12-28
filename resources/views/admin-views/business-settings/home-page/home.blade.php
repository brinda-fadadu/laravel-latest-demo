@extends('layouts.back-end.app')

@section('title', translate('Home Page Sections'))

@push('css_or_js')
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/plugins/summernote/summernote.min.css') }}" rel="stylesheet">
    <link href="{{ dynamicAsset(path: 'public/assets/back-end/css/select2.min.css') }}" rel="stylesheet">
    <style>
         .tabs { display: flex; gap: 0; border-bottom: 1px solid #d2d2d7; background: white; padding: 0 20px; }
        .tab { padding: 12px 20px; cursor: pointer; border-bottom: 2px solid transparent; color: #666; }
        .tab.active { border-bottom-color: #000; color: #000; font-weight: 500; }
        
        .tab-content { display: none; width: 100%; }
        .tab-content.active { display: block; }
        
        .container { max-width: 900px; margin: 0 auto; padding: 20px; }
        
        .header { display: flex; justify-content: space-between; align-items: center; background: #e8e8ed; padding: 16px 20px; border-radius: 8px; margin-bottom: 16px; }
        .header h2 { font-size: 16px; font-weight: 600; color: #1d1d1f; }
        .header-actions { display: flex; gap: 8px; align-items: center; }
        .btn-edit-all { padding: 6px 16px; border: 1px solid #0066cc; color: #0066cc; background: white; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .btn-menu { background: none; border: none; font-size: 20px; cursor: pointer; color: #666; }
        .show-weights { font-size: 12px; color: #666; display: flex; align-items: center; gap: 4px; }
        
        .sortable-container { min-height: 50px; }
        .section-item { background: white; border: 1px solid #d2d2d7; border-radius: 8px; padding: 20px; margin-bottom: 12px; display: flex; align-items: flex-start; gap: 16px; transition: all 0.2s ease; }
        .section-item:hover { box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); }
        .section-item.dragging { opacity: 0.5; transform: rotate(2deg); box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2); }
        .section-item.drag-over { border-color: #0066cc; background-color: #f0f8ff; }
        .drag-handle { color: #d2d2d7; cursor: grab; font-size: 18px; line-height: 1; }
        .drag-handle:active { cursor: grabbing; }
        .section-content { flex: 1; }
        .section-title { font-size: 14px; font-weight: 600; color: #1d1d1f; margin-bottom: 8px; }
        .section-description { font-size: 13px; color: #1d1d1f; margin-bottom: 8px; line-height: 1.5; }
        .section-meta { display: flex; flex-wrap: wrap; gap: 8px; font-size: 11px; color: #86868b; }
        .meta-tag { background: #f5f5f7; padding: 2px 8px; border-radius: 4px; }
        .section-actions { display: flex; gap: 8px; }
        .btn-edit { padding: 6px 16px; border: 1px solid #0066cc; color: #0066cc; background: white; border-radius: 6px; cursor: pointer; font-size: 13px; }
        
          #addSectionModal .form-control:focus,
    #addSectionModal .form-select:focus {
        border-color: #0066cc;
        box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
        background-color: white;
        outline: none;
    }
    
    #addSectionModal .btn:hover {
        opacity: 0.9;
        transition: all 0.2s;
    }
    
    #addSectionModal .btn-close:hover {
        opacity: 1;
    }
    
    #addSectionModal .modal-content {
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    }

    /* Edit Section Modal - enhanced theme styles */
    #editSectionModal .modal-content {
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        border: none;
    }
    #editSectionModal .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e8e8ed;
    }
    #editSectionModal .modal-title {
        font-size: 18px;
        font-weight: 600;
        color: #1d1d1f;
    }
    #editSectionModal .edit-section-close-btn {
        width: 32px;
        height: 32px;
        padding: 0;
        border: none;
        background: transparent;
        color: #1d1d1f;
        font-size: 20px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        transition: background 0.2s, color 0.2s;
    }
    #editSectionModal .edit-section-close-btn:hover {
        background: #e8e8ed;
        color: #1d1d1f;
    }
    #editSectionModal .edit-section-close-btn i {
        font-size: 1.25rem;
    }
    #editSectionModal .form-control,
    #editSectionModal .form-select {
        border-radius: 8px;
        border: 1px solid #d2d2d7;
        padding: 10px 14px;
        font-size: 14px;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    #editSectionModal .form-control:focus,
    #editSectionModal .form-select:focus {
        border-color: #0066cc;
        box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.15);
        background-color: #fff;
        outline: none;
    }
    #editSectionModal .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #1d1d1f;
        margin-bottom: 8px;
    }
    #editSectionModal .edit-section-checkbox-wrap {
        padding: 14px 18px;
        background: #f5f5f7;
        border: 1px solid #d2d2d7;
        border-radius: 8px;
        transition: border-color 0.2s, background 0.2s;
        min-height: 52px;
        overflow: visible;
    }
    #editSectionModal .edit-section-checkbox-wrap .form-check-input {
        margin-right: 0;
    }
    #editSectionModal .edit-section-checkbox-wrap .form-check-label {
        margin-left: 24px;
    }
    #editSectionModal .edit-section-checkbox-wrap:hover {
        background: #ebebed;
        border-color: #c7c7cc;
    }
    #editSectionModal .form-check-input:checked {
        background-color: #0066cc;
        border-color: #0066cc;
    }
    #editSectionModal .form-check-input:focus {
        box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.2);
    }
    #editSectionModal .edit-section-footer {
        padding-top: 20px;
        margin-top: 8px;
        border-top: 1px solid #e8e8ed;
        gap: 12px;
    }
    #editSectionModal .btn-cancel-edit {
        padding: 10px 22px;
        border-radius: 8px;
        border: 1px solid #d2d2d7;
        background: #fff;
        color: #1d1d1f;
        font-size: 14px;
        font-weight: 500;
        transition: background 0.2s, border-color 0.2s;
    }
    #editSectionModal .btn-cancel-edit:hover {
        background: #f5f5f7;
        border-color: #c7c7cc;
    }
    #editSectionModal .btn-update-section {
        padding: 10px 22px;
        border-radius: 8px;
        background: #0066cc;
        border: 1px solid #0066cc;
        color: #fff;
        font-size: 14px;
        font-weight: 500;
        transition: background 0.2s, transform 0.1s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    #editSectionModal .btn-update-section i {
        font-size: 14px;
    }
    #editSectionModal .btn-update-section:hover {
        background: #0052a3;
        border-color: #0052a3;
        color: #fff;
    }
    #editSectionModal .edit-section-helper {
        font-size: 12px;
        color: #86868b;
        margin-top: 6px;
    }

            .section-actions { display: flex; gap: 8px; }
        .btn-edit { padding: 6px 16px; border: 1px solid #0066cc; color: #0066cc; background: white; border-radius: 6px; cursor: pointer; font-size: 13px; }
        .btn-configure { padding: 6px 16px; border: 1px solid #28a745; color: #28a745; background: white; border-radius: 6px; cursor: pointer; font-size: 13px; display: flex; align-items: center; gap: 6px; }
        .btn-configure:hover { background: #28a745; color: white; }
        .btn-edit:hover { background: #0066cc; color: white; }
      .btn-delete { 
        padding: 6px 16px; 
        border: 1px solid #dc3545; 
        color: #dc3545; 
        background: white; 
        border-radius: 6px; 
        cursor: pointer; 
        font-size: 13px; 
        display: flex; 
        align-items: center; 
        gap: 6px;
        transition: all 0.2s ease;
    }
    .btn-delete:hover { 
        background: #dc3545; 
        color: white; 
    }
    </style>
    
@endpush

@section('content')
<div class="content container-fluid">
    <div class="mb-3">
        <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
            <img src="{{dynamicAsset(path: 'public/assets/back-end/img/Pages.png')}}" width="20" alt="">
            {{translate('Home Page Sections')}}
        </h2>
    </div>
    {{-- @include('admin-views.business-settings.home-page-inline-menu') --}}
    
    <div class="row">
        <div class="card m-auto w-100">
                <div class="card-header">
                    <h5 class="mb-0">{{translate('Home Page Sections')}}</h5>
                    <small class="text-muted">{{translate('Create and Rearrange Sections')}}</small>
                </div>

                <div class="tabs m-auto">
                    <div class="tab" data-tab="header">Header</div>
                    <div class="tab active" data-tab="content">Content</div>
                </div>
                
                <!-- Preview Tab Content -->
                <div class="tab-content" id="preview-content">
                    <div class="container">
                        <div class="header">
                            <h2>Preview</h2>
                        </div>
                        <div style="padding: 20px; background: white; border-radius: 8px;">
                            <p>Preview of your home page will be displayed here...</p>
                            <button class="btn-edit-all" onclick="previewChanges()">Open Full Preview</button>
                        </div>
                    </div>
                </div>
                
                <!-- Header Tab Content -->
                <div class="tab-content" id="header-content">
                    <div class="container">
                        <div class="header">
                            <h2>Header Settings</h2>
                        </div>
                        <div style="padding: 20px; background: white; border-radius: 8px;">
                            <p>Header configuration options will be displayed here...</p>
                        </div>
                    </div>
                </div>
                
                <!-- Content Tab Content -->
                <div class="tab-content active" id="content-content">
                    <div class="container">
                        <div class="header">
                            <h2>Content Sections</h2>
                        
                        </div>
                        
                        <div class="sortable-container">
                            @foreach ($home_sections as $home_section)
                                <div class="section-item" data-section-id="{{ $home_section->id }}" draggable="true">
                                    <span class="drag-handle">⋮⋮</span>
                                    <div class="section-content">
                                        <div class="section-title">{{ $home_section->section_name }}</div>
                                        <div class="section-description">{{ $home_section->description }}</div>
                                        <div class="section-meta">
                                            <span class="meta-tag">Template: {{ $templates[$home_section->template]['name'] ?? ucfirst(str_replace('_', ' ', $home_section->template)) }}</span>
                                            <span class="meta-tag">Status: {{ $home_section->is_enabled ? 'Enabled' : 'Disabled' }}</span>
                                        </div>
                                    </div>
                                    <div class="section-actions">
                                        @if (in_array($home_section->template, ['slider', 'our_featured_stories', 'our_reviews_spotlight', 'our_blog', 'top_producer_of_the_month', 'explore_categories', 'latest_products', 'our_best_highlights', 'spotlight_deals', 'stay_connected_and_engage_with_us']))

                                            @php
                                                $routeName = $templates[$home_section->template]['route'] ?? null;
                                                $route = route($routeName);
                                            @endphp

                                            <a class="btn-configure" href="{{ $route }}?section_id={{ $home_section->id }}&type={{ $home_section->template }}" >
                                                <i class="fas fa-cog"></i> Configure
                                            </a>
                                        @endif
                                        <button class="btn-edit" onclick="editSection({{ $home_section->id }}, '{{ $home_section->section_name }}', '{{ $home_section->description }}', '{{ $home_section->template }}', {{ $home_section->is_enabled ?? 1 }})">Edit</button>
                                        <button class="btn-delete" onclick="deleteSection({{ $home_section->id }}, '{{ $home_section->section_name }}')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <button class="add-section-btn btn-edit" onClick="openAddSectionModal()">+ Add Section</button>
                        <div style="font-size: 12px; color: #86868b; margin-top: 8px;">to "Content Sections"</div>
                    </div>
                </div>
            </div>
    </div>
</div>

@include('admin-views.business-settings.home-page.modals.add-section-modal', ['templates' => $templates])
@include('admin-views.business-settings.home-page.modals.edit-section-modal', ['templates' => $templates])


@endsection

@push('script')
    <script src="{{ dynamicAsset(path: 'public/assets/back-end/js/select2.min.js') }}"></script>
    <script>
        // Tab switching functionality
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.tab');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs
                    tabs.forEach(t => t.classList.remove('active'));
                    
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Hide all tab contents
                    tabContents.forEach(content => content.classList.remove('active'));
                    
                    // Show corresponding content
                    const tabName = this.getAttribute('data-tab');
                    const targetContent = document.getElementById(tabName + '-content');
                    if (targetContent) {
                        targetContent.classList.add('active');
                    }
                });
            });
        });

        function openAddSectionModal() {
            $('#addSectionModal').modal('show');
        }

        function previewChanges() {
            // Open preview in new tab
            window.open('/preview/home-page', '_blank');
        }

        // Simple drag and drop functionality
        function initializeSortable() {
            const sortableContainer = document.querySelector('.sortable-container');
            if (!sortableContainer) return;
            
            let draggedElement = null;
            let placeholder = null;

            // Create placeholder element
            function createPlaceholder() {
                const div = document.createElement('div');
                div.className = 'section-item';
                div.style.cssText = 'height: 80px; background: #f0f8ff; border: 2px dashed #0066cc; opacity: 0.5; margin-bottom: 12px;';
                div.innerHTML = '<div style="display: flex; align-items: center; justify-content: center; height: 100%; color: #0066cc; font-size: 14px;">Drop here</div>';
                return div;
            }

            // Handle drag start
            sortableContainer.addEventListener('dragstart', function(e) {
                draggedElement = e.target.closest('.section-item');
                if (!draggedElement) return;
                
                draggedElement.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/html', draggedElement.outerHTML);
                
                // Create and insert placeholder
                placeholder = createPlaceholder();
                draggedElement.parentNode.insertBefore(placeholder, draggedElement.nextSibling);
            });

            // Handle drag over
            sortableContainer.addEventListener('dragover', function(e) {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'move';
                
                const afterElement = getDragAfterElement(sortableContainer, e.clientY);
                if (afterElement == null) {
                    if (placeholder && placeholder.parentNode) {
                        sortableContainer.appendChild(placeholder);
                    }
                } else {
                    if (placeholder && placeholder.parentNode) {
                        sortableContainer.insertBefore(placeholder, afterElement);
                    }
                }
            });

            // Handle drag enter
            sortableContainer.addEventListener('dragenter', function(e) {
                e.preventDefault();
                const targetElement = e.target.closest('.section-item');
                if (targetElement && targetElement !== draggedElement) {
                    targetElement.classList.add('drag-over');
                }
            });

            // Handle drag leave
            sortableContainer.addEventListener('dragleave', function(e) {
                const targetElement = e.target.closest('.section-item');
                if (targetElement) {
                    targetElement.classList.remove('drag-over');
                }
            });

            // Handle drop
            sortableContainer.addEventListener('drop', function(e) {
                e.preventDefault();
                
                if (!draggedElement || !placeholder) return;
                
                // Remove drag styles
                document.querySelectorAll('.section-item').forEach(item => {
                    item.classList.remove('drag-over', 'dragging');
                });
                
                // Move the dragged element to placeholder position
                placeholder.parentNode.insertBefore(draggedElement, placeholder);
                placeholder.remove();
                
                // Update order in backend
                updateSectionOrder();
                
                // Clean up
                draggedElement = null;
                placeholder = null;
            });

            // Handle drag end
            sortableContainer.addEventListener('dragend', function(e) {
                // Clean up drag styles
                document.querySelectorAll('.section-item').forEach(item => {
                    item.classList.remove('drag-over', 'dragging');
                });
                
                // Remove placeholder if it still exists
                if (placeholder && placeholder.parentNode) {
                    placeholder.remove();
                }
                
                draggedElement = null;
                placeholder = null;
            });

            // Helper function to find the element after which to insert
            function getDragAfterElement(container, y) {
                const draggableElements = [...container.querySelectorAll('.section-item:not(.dragging)')];
                
                return draggableElements.reduce((closest, child) => {
                    const box = child.getBoundingClientRect();
                    const offset = y - box.top - box.height / 2;
                    
                    if (offset < 0 && offset > closest.offset) {
                        return { offset: offset, element: child };
                    } else {
                        return closest;
                    }
                }, { offset: Number.NEGATIVE_INFINITY }).element;
            }

            // Function to update section order in backend
            function updateSectionOrder() {
                const sectionIds = [];
                document.querySelectorAll('.section-item[data-section-id]').forEach((item, index) => {
                    const sectionId = item.getAttribute('data-section-id');
                    if (sectionId) {
                        sectionIds.push({
                            id: sectionId,
                            order: index + 1
                        });
                    }
                });
                
                // Send AJAX request to update order
                fetch('{{ route("admin.business-settings.home-page.update-section-order") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        sections: sectionIds
                    })
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Response from server:', data);
                     toastr.success(data.message);
                })
                .catch(error => {
                    console.error('Error updating section order:', error);
                    if (typeof toastr !== 'undefined') {
                        toastr.error('Error updating section order');
                    }
                });
            }
        }

        document.addEventListener('DOMContentLoaded', initializeSortable);

         document.addEventListener('DOMContentLoaded', function() {
            const sectionButtons = document.querySelectorAll('.section-type-btn');
            
            // sectionButtons.forEach(button => {
            //     button.addEventListener('click', function() {
            //         const sectionType = this.textContent.trim();
            //         console.log('Selected section type:', sectionType);
                    
            //         const modal = bootstrap.Modal.getInstance(document.getElementById('addSectionModal'));
            //         modal.hide();
                    
            //         alert('Adding section: ' + sectionType);
            //     });
            // });
        });

        function openAddSectionModal() {
            $('#addSectionModal').modal('show');
        }

        function editSection(id, name, description, template, isEnabled) {
            // Populate the edit modal with current values
            console.log('Editing section:', id, name, description, template, Boolean(isEnabled));
            document.getElementById('editSectionId').value = id;
            document.getElementById('editSectionName').value = name;
            document.getElementById('editSectionDescription').value = description;
            document.getElementById('editSectionType').value = template;
            document.getElementById('editSectionEnabled').checked = Boolean(isEnabled);
            
            
            // Show the edit modal
            $('#editSectionModal').modal('show');
        }

        function configureSection(sectionId, template) {
            console.log('Configuring section:', sectionId, 'with template:', template);
            
            // You can redirect to a specific configuration page based on the template
            switch(template) {
                case 'hero_banner':
                    window.location.href = `?id=${sectionId}&type=hero_banner`;
                    break;
                case 'featured_products':
                    window.location.href = `?id=${sectionId}&type=featured_products`;
                    break;
                case 'testimonials':
                    window.location.href = `?id=${sectionId}&type=testimonials`;
                    break;
                case 'newsletter':
                    window.location.href = `?id=${sectionId}&type=newsletter`;
                    break;
                default:
                    // Open a generic configuration modal
                    openConfigurationModal(sectionId, template);
                    break;
            }
        }

        function openConfigurationModal(sectionId, template) {
            // Create and show a configuration modal dynamically
            const modalHtml = `
                <div class="modal fade" id="configurationModal" tabindex="-1" aria-labelledby="configurationModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content" style="border: none; border-radius: 12px; overflow: hidden;">
                            <div class="modal-header" style="background: white; border-bottom: 1px solid #d2d2d7; padding: 20px 24px;">
                                <h5 class="modal-title" id="configurationModalLabel" style="font-size: 17px; font-weight: 600; color: #1d1d1f;">
                                    <i class="fas fa-cog me-2" style="color: #28a745;"></i>Configure Section - ${template}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" style="background: white; padding: 24px;">
                                <div class="text-center">
                                    <div class="mb-4">
                                        <i class="fas fa-cog" style="font-size: 48px; color: #28a745; opacity: 0.5;"></i>
                                    </div>
                                    <h4 style="color: #1d1d1f; margin-bottom: 16px;">Section Configuration</h4>
                                    <p style="color: #86868b; margin-bottom: 24px;">
                                        Configure the content and settings for this ${template} section.
                                    </p>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <button class="btn btn-outline-primary w-100" onclick="redirectToContentManager(${sectionId})">
                                                <i class="fas fa-edit me-2"></i>Content Manager
                                            </button>
                                        </div>
                                        <div class="col-md-6">
                                            <button class="btn btn-outline-success w-100" onclick="redirectToSettings(${sectionId})">
                                                <i class="fas fa-sliders-h me-2"></i>Section Settings
                                            </button>
                                        </div>
                                        <div class="col-md-6">
                                            <button class="btn btn-outline-info w-100" onclick="redirectToDesign(${sectionId})">
                                                <i class="fas fa-paint-brush me-2"></i>Design Options
                                            </button>
                                        </div>
                                        <div class="col-md-6">
                                            <button class="btn btn-outline-warning w-100" onclick="previewSection(${sectionId})">
                                                <i class="fas fa-eye me-2"></i>Preview Section
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer" style="background: #f5f5f7; border-top: 1px solid #d2d2d7; padding: 16px 24px;">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            const existingModal = document.getElementById('configurationModal');
            if (existingModal) {
                existingModal.remove();
            }
            
            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('configurationModal'));
            modal.show();
            
            // Clean up when modal is hidden
            document.getElementById('configurationModal').addEventListener('hidden.bs.modal', function() {
                this.remove();
            });
        }

        function redirectToContentManager(sectionId) {
            window.location.href = `?section_id=${sectionId}`;
        }

        function redirectToSettings(sectionId) {
            window.location.href = `?section_id=${sectionId}`;
        }

        function redirectToDesign(sectionId) {
            window.location.href = `?section_id=${sectionId}`;
        }

        function previewSection(sectionId) {
            window.open(`?section_id=${sectionId}`, '_blank');
        }

        function deleteSection(id, name) {
            Swal.fire({
                title: '{{ translate("are_you_sure_delete_this") }} ?',
                text: "{{ translate('you_will_not_be_able_to_revert_this') }}!",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ translate("yes_delete_it") }}!',
                cancelButtonText: '{{ translate("cancel") }}',
            }).then((result) => {
                if (result.value) {
                    // Show loading state
                    const sectionElement = document.querySelector(`[data-section-id="${id}"]`);
                    if (sectionElement) {
                        sectionElement.style.opacity = '0.5';
                        sectionElement.style.pointerEvents = 'none';
                    }

                    // Create and submit form
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '{{ route("admin.business-settings.home-page.delete-home-section") }}';

                    // Add CSRF token
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    form.appendChild(csrfInput);

                    // Add section_id
                    const sectionIdInput = document.createElement('input');
                    sectionIdInput.type = 'hidden';
                    sectionIdInput.name = 'section_id';
                    sectionIdInput.value = id;
                    form.appendChild(sectionIdInput);

                    // Append form to body and submit
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }
    </script>
@endpush