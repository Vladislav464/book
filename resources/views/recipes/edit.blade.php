@extends('layouts.app')

@section('title', 'Редактировать рецепт - ' . $recipe->title)

@section('content')
<div class="edit-recipe-page">
    <!-- Заголовок -->
    <div class="page-header">
        <div class="header-content">
            <h1><i class="fas fa-edit"></i> Редактировать рецепт</h1>
            <p>Внесите изменения в ваш кулинарный шедевр</p>
        </div>
        <div class="header-info">
            <div class="recipe-info-badge">
                <i class="fas fa-calendar"></i>
                <span>Создан: {{ $recipe->created_at->format('d.m.Y') }}</span>
            </div>
            <div class="recipe-info-badge">
                <i class="fas fa-eye"></i>
                <span>Просмотров: {{ $recipe->views }}</span>
            </div>
        </div>
    </div>

    <!-- Форма редактирования -->
    <div class="edit-form-container">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Успешно!</strong>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Ошибка!</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('recipes.update', $recipe) }}" enctype="multipart/form-data" id="editForm">
            @csrf
            @method('PUT')

            <!-- Текущее изображение -->
            <div class="current-image-section">
                <h3><i class="fas fa-image"></i> Текущее изображение</h3>
                <div class="current-image-container">
                    @if($recipe->image)
                        <div class="image-with-controls">
                            <img src="{{ asset('storage/' . $recipe->image) }}" 
                                 alt="{{ $recipe->title }}"
                                 class="current-image">
                            <div class="image-controls">
                                <label class="checkbox-control">
                                    <input type="checkbox" name="remove_image" value="1">
                                    <span class="checkmark"></span>
                                    Удалить изображение
                                </label>
                            </div>
                        </div>
                    @else
                        <div class="no-image-message">
                            <i class="fas fa-image fa-3x"></i>
                            <p>Изображение не загружено</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Загрузка нового изображения -->
            <div class="new-image-section">
                <h3><i class="fas fa-cloud-upload-alt"></i> Новое изображение</h3>
                <div class="upload-area" id="uploadArea">
                    <div class="upload-content" id="uploadContent">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <h4>Перетащите новое изображение</h4>
                        <p>или нажмите для выбора файла</p>
                        <span class="upload-formats">JPG, PNG, GIF • до 5 MB</span>
                        <input type="file" 
                               id="image" 
                               name="image" 
                               accept="image/*"
                               class="file-input">
                    </div>
                    <div class="image-preview" id="imagePreview" style="display: none;">
                        <img id="previewImage" src="" alt="Предпросмотр">
                        <div class="preview-actions">
                            <button type="button" class="preview-btn delete" onclick="removeNewImage()">
                                <i class="fas fa-trash"></i> Удалить
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Основная информация -->
            <div class="form-section">
                <h3><i class="fas fa-info-circle"></i> Основная информация</h3>
                
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="title" class="form-label">Название рецепта *</label>
                        <input type="text" 
                               id="title" 
                               name="title" 
                               class="form-control"
                               value="{{ old('title', $recipe->title) }}"
                               required>
                    </div>

                    <div class="form-group full-width">
                        <label for="description" class="form-label">Описание рецепта *</label>
                        <textarea id="description" 
                                  name="description" 
                                  class="form-control"
                                  rows="4"
                                  required>{{ old('description', $recipe->description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="category_id" class="form-label">Категория *</label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            <option value="">Выберите категорию</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                        {{ old('category_id', $recipe->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="difficulty" class="form-label">Сложность *</label>
                        <select id="difficulty" name="difficulty" class="form-control" required>
                            <option value="">Выберите сложность</option>
                            <option value="easy" {{ old('difficulty', $recipe->difficulty) == 'easy' ? 'selected' : '' }}>Легко</option>
                            <option value="medium" {{ old('difficulty', $recipe->difficulty) == 'medium' ? 'selected' : '' }}>Средне</option>
                            <option value="hard" {{ old('difficulty', $recipe->difficulty) == 'hard' ? 'selected' : '' }}>Сложно</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="cooking_time" class="form-label">Время приготовления (мин) *</label>
                        <input type="number" 
                               id="cooking_time" 
                               name="cooking_time" 
                               class="form-control"
                               value="{{ old('cooking_time', $recipe->cooking_time) }}"
                               min="1"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="servings" class="form-label">Количество порций *</label>
                        <input type="number" 
                               id="servings" 
                               name="servings" 
                               class="form-control"
                               value="{{ old('servings', $recipe->servings) }}"
                               min="1"
                               required>
                    </div>
                </div>
            </div>

            <!-- Ингредиенты -->
            <div class="form-section">
                <h3><i class="fas fa-shopping-basket"></i> Ингредиенты *</h3>
                <div class="form-group">
                    <textarea id="ingredients" 
                              name="ingredients" 
                              class="form-control ingredients-textarea"
                              rows="8"
                              required>{{ old('ingredients', $recipe->ingredients) }}</textarea>
                </div>
            </div>

            <!-- Инструкции -->
            <div class="form-section">
                <h3><i class="fas fa-list-ol"></i> Способ приготовления *</h3>
                <div class="form-group">
                    <textarea id="instructions" 
                              name="instructions" 
                              class="form-control instructions-textarea"
                              rows="10"
                              required>{{ old('instructions', $recipe->instructions) }}</textarea>
                </div>
            </div>

            <!-- Статус публикации (только для админов) -->
            @if(auth()->user()->is_admin)
            <div class="form-section">
                <h3><i class="fas fa-globe"></i> Статус публикации</h3>
                <div class="form-group">
                    <label class="checkbox-control large">
                        <input type="checkbox" 
                               name="is_published" 
                               value="1"
                               {{ old('is_published', $recipe->is_published) ? 'checked' : '' }}>
                        <span class="checkmark"></span>
                        <div class="checkbox-content">
                            <strong>Опубликован</strong>
                            <p>Рецепт будет виден всем пользователям</p>
                        </div>
                    </label>
                </div>
            </div>
            @endif

            <!-- Кнопки действий -->
            <div class="form-actions">
                <div class="action-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Сохранить изменения
                    </button>
                    <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-outline">
                        <i class="fas fa-times"></i> Отмена
                    </a>
                </div>
                
                <!-- Кнопка удаления (только для автора или админа) -->
                @if(auth()->id() == $recipe->user_id || auth()->user()->is_admin)
                <div class="danger-zone">
                    <h4><i class="fas fa-exclamation-triangle"></i> Опасная зона</h4>
                    <button type="button" 
                            class="btn btn-danger" 
                            onclick="confirmDelete()">
                        <i class="fas fa-trash"></i> Удалить рецепт
                    </button>
                    <p class="danger-hint">Это действие нельзя отменить. Все данные рецепта будут удалены.</p>
                </div>
                @endif
            </div>
        </form>

        <!-- Форма удаления (скрытая) -->
        <form id="deleteForm" action="{{ route('recipes.destroy', $recipe) }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection

@section('styles')
<style>
.edit-recipe-page {
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
}

.page-header {
    background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-content h1 {
    font-size: 2.5rem;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.header-info {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.recipe-info-badge {
    background: rgba(255, 255, 255, 0.2);
    padding: 8px 15px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.edit-form-container {
    background: white;
    border-radius: 15px;
    padding: 40px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.form-section {
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 2px solid #f0f0f0;
}

.form-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.form-section h3 {
    font-size: 1.5rem;
    color: #2c3e50;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: #2c3e50;
}

.form-control {
    width: 100%;
    padding: 15px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 16px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    outline: none;
}

.ingredients-textarea,
.instructions-textarea {
    font-family: 'Courier New', monospace;
    line-height: 1.6;
    white-space: pre-wrap;
    min-height: 200px;
    resize: vertical;
}

/* Изображения */
.current-image-section,
.new-image-section {
    margin-bottom: 40px;
}

.current-image-container {
    margin-top: 20px;
}

.image-with-controls {
    display: flex;
    flex-direction: column;
    gap: 20px;
    align-items: flex-start;
}

.current-image {
    max-width: 100%;
    max-height: 300px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.no-image-message {
    text-align: center;
    padding: 40px;
    background: #f8f9fa;
    border-radius: 10px;
    color: #7f8c8d;
}

.image-controls {
    display: flex;
    gap: 20px;
    align-items: center;
}

.checkbox-control {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    user-select: none;
}

.checkbox-control.large {
    align-items: flex-start;
}

.checkbox-control.large .checkbox-content {
    flex: 1;
}

.checkbox-content strong {
    display: block;
    margin-bottom: 5px;
    color: #2c3e50;
}

.checkbox-content p {
    color: #7f8c8d;
    font-size: 0.9rem;
    margin: 0;
}

.checkbox-control input[type="checkbox"] {
    display: none;
}

.checkmark {
    width: 20px;
    height: 20px;
    border: 2px solid #ddd;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.checkbox-control input:checked + .checkmark {
    background: #3498db;
    border-color: #3498db;
}

.checkbox-control input:checked + .checkmark::after {
    content: '✓';
    color: white;
    font-weight: bold;
}

/* Загрузка изображения */
.upload-area {
    border: 3px dashed #e0e0e0;
    border-radius: 15px;
    padding: 40px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 20px;
    position: relative;
    overflow: hidden;
}

.upload-area:hover {
    border-color: #3498db;
    background: #f0f8ff;
}

.upload-content {
    color: #7f8c8d;
}

.upload-content i {
    font-size: 3rem;
    margin-bottom: 15px;
    color: #bdc3c7;
}

.upload-content h4 {
    margin-bottom: 10px;
    color: #2c3e50;
}

.upload-formats {
    display: block;
    margin-top: 10px;
    font-size: 0.9rem;
    color: #95a5a6;
}

.file-input {
    position: absolute;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    opacity: 0;
    cursor: pointer;
}

.image-preview {
    margin-top: 20px;
    text-align: center;
}

#previewImage {
    max-width: 100%;
    max-height: 300px;
    border-radius: 10px;
    margin-bottom: 15px;
}

.preview-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.preview-btn {
    padding: 10px 20px;
    background: #e74c3c;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
}

.preview-btn:hover {
    background: #c0392b;
}

/* Кнопки действий */
.form-actions {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-top: 50px;
    padding-top: 30px;
    border-top: 2px solid #f0f0f0;
}

.action-group {
    display: flex;
    gap: 15px;
}

.btn {
    padding: 12px 25px;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s;
    border: none;
    text-decoration: none;
}

.btn-primary {
    background: #3498db;
    color: white;
}

.btn-primary:hover {
    background: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
}

.btn-outline {
    background: white;
    color: #3498db;
    border: 2px solid #3498db;
}

.btn-outline:hover {
    background: #3498db;
    color: white;
}

.btn-danger {
    background: #e74c3c;
    color: white;
}

.btn-danger:hover {
    background: #c0392b;
}

/* Опасная зона */
.danger-zone {
    text-align: right;
}

.danger-zone h4 {
    color: #e74c3c;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    justify-content: flex-end;
}

.danger-hint {
    margin-top: 10px;
    font-size: 0.9rem;
    color: #7f8c8d;
    max-width: 300px;
}

/* Уведомления */
.alert {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    animation: slideIn 0.5s ease;
}

@keyframes slideIn {
    from { transform: translateX(-20px); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
}

.alert i {
    font-size: 1.5rem;
    margin-top: 5px;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border-left: 4px solid #28a745;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border-left: 4px solid #dc3545;
}

/* Адаптивность */
@media (max-width: 768px) {
    .page-header {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
    
    .header-info {
        flex-direction: row;
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 30px;
    }
    
    .danger-zone {
        text-align: center;
    }
    
    .action-group {
        width: 100%;
        justify-content: center;
    }
    
    .btn {
        flex: 1;
        justify-content: center;
    }
}
</style>
@endsection

@section('scripts')
<script>
// Загрузка нового изображения
const uploadArea = document.getElementById('uploadArea');
const uploadContent = document.getElementById('uploadContent');
const imagePreview = document.getElementById('imagePreview');
const previewImage = document.getElementById('previewImage');
const fileInput = document.querySelector('.file-input');

uploadArea.addEventListener('click', () => fileInput.click());
uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#3498db';
    uploadArea.style.background = '#f0f8ff';
});

uploadArea.addEventListener('dragleave', () => {
    uploadArea.style.borderColor = '#e0e0e0';
    uploadArea.style.background = '';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#e0e0e0';
    uploadArea.style.background = '';
    
    if (e.dataTransfer.files.length) {
        handleImageFile(e.dataTransfer.files[0]);
    }
});

fileInput.addEventListener('change', (e) => {
    if (e.target.files.length) {
        handleImageFile(e.target.files[0]);
    }
});

function handleImageFile(file) {
    if (!file.type.match('image.*')) {
        alert('Пожалуйста, выберите изображение');
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        alert('Изображение должно быть меньше 5MB');
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        previewImage.src = e.target.result;
        uploadContent.style.display = 'none';
        imagePreview.style.display = 'block';
    };
    reader.readAsDataURL(file);
}

function removeNewImage() {
    previewImage.src = '';
    uploadContent.style.display = 'block';
    imagePreview.style.display = 'none';
    fileInput.value = '';
}

// Подтверждение удаления
function confirmDelete() {
    if (confirm('Вы уверены, что хотите удалить этот рецепт?\nЭто действие нельзя отменить.')) {
        document.getElementById('deleteForm').submit();
    }
}

// Подсчет символов для textarea
function setupCharacterCount() {
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        const charCount = document.createElement('div');
        charCount.className = 'char-count';
        charCount.style.fontSize = '0.9rem';
        charCount.style.color = '#7f8c8d';
        charCount.style.marginTop = '5px';
        charCount.style.textAlign = 'right';
        
        textarea.parentNode.insertBefore(charCount, textarea.nextSibling);
        
        function updateCount() {
            const count = textarea.value.length;
            charCount.textContent = `${count} символов`;
            
            if (count > 5000) {
                charCount.style.color = '#e74c3c';
            } else if (count > 3000) {
                charCount.style.color = '#f39c12';
            } else {
                charCount.style.color = '#27ae60';
            }
        }
        
        textarea.addEventListener('input', updateCount);
        updateCount(); // Инициализация
    });
}

// Инициализация
document.addEventListener('DOMContentLoaded', function() {
    setupCharacterCount();
    
    // Валидация формы
    document.getElementById('editForm').addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.style.borderColor = '#e74c3c';
                isValid = false;
            } else {
                field.style.borderColor = '';
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Пожалуйста, заполните все обязательные поля (отмечены *)');
        }
    });
});
</script>
@endsection