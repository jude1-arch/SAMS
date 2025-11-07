<?php
$pageTitle = 'My Profile';
$pageDescription = 'View and manage your personal information';
$pageIcon = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>';

$profilePhoto = $profile->avatar ? '/avatars/' . $profile->avatar : 'default-avatar.svg';
?>
<div class="container mx-auto px-6 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <?= $pageIcon ?>
                        <h2 class="text-2xl font-bold text-gray-900"><?= $pageTitle ?></h2>
                    </div>
                </div>
                <p class="mt-2 text-gray-600"><?= $pageDescription ?></p>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-1">
                        <div class="bg-gray-50 rounded-lg p-6 text-center">
                            <div class="mb-4">
                                <img id="avatarPreview"
                                    src="<?= BASE_URL . '/uploads/' . $profilePhoto ?>"
                                    alt="Profile Photo"
                                    class="w-32 h-32 rounded-full mx-auto object-cover border-4 border-white shadow-lg">
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-1"><?= $profile->first_name . ' ' . $profile->last_name ?></h3>
                            <p class="text-sm text-gray-600"><?= $profile->id_number ?></p>
                            <p class="text-sm text-gray-600 mb-4"><?= $profile->campus ?> Campus</p>
                            <div class="space-y-3">
                                <label for="avatarUpload" class="block">
                                    <span class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg cursor-pointer transition duration-200 inline-block">
                                        Change Photo
                                    </span>
                                    <input type="file" id="avatarUpload" name="avatar" accept="image/*" class="hidden">
                                </label>

                                <?php if ($profilePhoto !== 'default-avatar.svg'): ?>
                                    <button type="button" id="removeAvatar"
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-200">
                                        Remove Photo
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-2">
                        <form id="profileForm">
                            <div class="space-y-6">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                            <input type="text" value="<?= $profile->first_name ?>"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-500 cursor-not-allowed"
                                                disabled>
                                            <p class="text-xs text-gray-500 mt-1">This field cannot be edited</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                            <input type="text" value="<?= $profile->last_name ?>"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-500 cursor-not-allowed"
                                                disabled>
                                            <p class="text-xs text-gray-500 mt-1">This field cannot be edited</p>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-2">Student ID</label>
                                            <input type="text" value="<?= $profile->id_number ?>"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-500 cursor-not-allowed"
                                                disabled>
                                            <p class="text-xs text-gray-500 mt-1">This field cannot be edited</p>
                                        </div>
                                        <div>
                                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                            <input type="email" id="email" name="email" value="<?= $profile->email ?>"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                required>
                                        </div>
                                        <div>
                                            <label for="contact" class="block text-sm font-medium text-gray-700 mb-2">Contact Number</label>
                                            <input type="text" id="contact" name="contact_number" value="<?= $profile->contact_number ?>"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="e.g., +63 9XX XXX XXXX">
                                        </div>
                                        <div>
                                            <label for="civil_status" class="block text-sm font-medium text-gray-700 mb-2">Civil Status</label>
                                            <select id="civil_status" name="civil_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option value="">Select Civil Status</option>
                                                <?php foreach ($civilStatuses as $status): ?>
                                                    <option value="<?= $status->id ?>" <?= $profile->civil_status_id == $status->id ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($status->name) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="religion" class="block text-sm font-medium text-gray-700 mb-2">Religion</label>
                                            <select id="religion" name="religion" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option value="">Select Religion</option>
                                                <?php foreach ($religions as $religion): ?>
                                                    <option value="<?= $religion->id ?>" <?= $profile->religion_id == $religion->id ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($religion->name) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="sibling_order" class="block text-sm font-medium text-gray-700 mb-2">Sibling Order</label>
                                            <select id="sibling_order" name="sibling_order" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option value="">Select Sibling Order</option>
                                                <?php foreach ($siblingOrders as $order): ?>
                                                    <option value="<?= $order->id ?>" <?= $profile->sibling_order_id == $order->id ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($order->name) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="indigenous_affiliation" class="block text-sm font-medium text-gray-700 mb-2">Indigenous Affiliation</label>
                                            <select id="indigenous_affiliation" name="indigenous_affiliation" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option value="">Select Indigenous Affiliation</option>
                                                <?php foreach ($indigenousAffiliations as $affiliation): ?>
                                                    <option value="<?= $affiliation->id ?>" <?= $profile->indigenous_affiliation_id == $affiliation->id ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($affiliation->name) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div>
                                            <label for="parents_income" class="block text-sm font-medium text-gray-700 mb-2">Parents' Monthly Income</label>
                                            <select id="parents_income" name="parents_income" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                                <option value="">Select Income Range</option>
                                                <?php foreach ($parentIncomes as $income): ?>
                                                    <option value="<?= $income->id ?>" <?= $profile->parents_monthly_income_id == $income->id ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($income->range) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="md:col-span-2">
                                            <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                                            <textarea id="address" name="address" rows="3"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                                placeholder="Complete address"><?= $profile->address ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                                    <button type="button" id="resetForm"
                                        class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition duration-200">
                                        Reset Changes
                                    </button>
                                    <button type="submit"
                                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition duration-200">
                                        Update Profile
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="loadingModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
            <h3 class="text-lg font-medium text-gray-900 mt-4">Processing...</h3>
            <p class="text-sm text-gray-500 mt-2">Please wait while we update your profile.</p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const profileForm = document.getElementById('profileForm');
        const avatarUpload = document.getElementById('avatarUpload');
        const avatarPreview = document.getElementById('avatarPreview');
        const removeAvatar = document.getElementById('removeAvatar');
        const resetForm = document.getElementById('resetForm');
        const loadingModal = document.getElementById('loadingModal');

        const originalFormData = new FormData(profileForm);

        profileForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            showLoadingModal();

            try {
                const response = await fetch(baseUrl + '/api/student/profile/update', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    showAlert('Profile updated successfully!', 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showAlert(result.message || 'Failed to update profile', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('An error occurred while updating profile', 'error');
            } finally {
                hideLoadingModal();
            }
        });

        avatarUpload.addEventListener('change', async function(e) {
            const file = e.target.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                showAlert('Please select a valid image file', 'error');
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                showAlert('File size should not exceed 5MB', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('avatar', file);

            showLoadingModal();

            try {
                const response = await fetch(baseUrl + '/api/student/profile/upload-avatar', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    avatarPreview.src = result.avatar_url;
                    showAlert('Profile photo updated successfully!', 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else {
                    showAlert(result.message || 'Failed to upload photo', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('An error occurred while uploading photo', 'error');
            } finally {
                hideLoadingModal();
            }
        });

        if (removeAvatar) {
            removeAvatar.addEventListener('click', async function() {
                if (!confirm('Are you sure you want to remove your profile photo?')) {
                    return;
                }

                showLoadingModal();

                try {
                    const response = await fetch(baseUrl + '/api/student/profile/delete-avatar', {
                        method: 'POST'
                    });

                    const result = await response.json();

                    if (result.success) {
                        showAlert('Profile photo removed successfully!', 'success');
                        setTimeout(() => {
                            location.reload();
                        }, 1500);
                    } else {
                        showAlert(result.message || 'Failed to remove photo', 'error');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showAlert('An error occurred while removing photo', 'error');
                } finally {
                    hideLoadingModal();
                }
            });
        }

        resetForm.addEventListener('click', function() {
            profileForm.reset();
            const inputs = profileForm.querySelectorAll('input, textarea');
            inputs.forEach(input => {
                if (!input.disabled) {
                    const originalValue = originalFormData.get(input.name);
                    if (originalValue !== null) {
                        input.value = originalValue;
                    }
                }
            });
        });

        function showLoadingModal() {
            loadingModal.classList.remove('hidden');
        }

        function hideLoadingModal() {
            loadingModal.classList.add('hidden');
        }

        function showAlert(message, type = 'info') {
            const alertColors = {
                success: 'bg-green-100 border-green-500 text-green-700',
                error: 'bg-red-100 border-red-500 text-red-700',
                info: 'bg-blue-100 border-blue-500 text-blue-700'
            };

            const alert = document.createElement('div');
            alert.className = `fixed top-4 right-4 p-4 rounded-lg border-l-4 ${alertColors[type]} shadow-lg z-50 max-w-md`;
            alert.innerHTML = `
            <div class="flex items-center">
                <span class="mr-2">${message}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-lg font-bold">&times;</button>
            </div>
        `;

            document.body.appendChild(alert);

            setTimeout(() => {
                alert.remove();
            }, 5000);
        }
    });
</script>