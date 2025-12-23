@extends('admin.layout')

@section('title', 'Управление категориями')
@section('page-title', 'Управление категориями')

@section('content')
<div class="categories-admin">
    <!-- Форма добавления категории -->
    <div class="admin-card">
        <h3><i class="fas fa-plus-circle"></i> Добавить новую категорию</h3>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="admin-form">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label for="name" class="form-label">Название категории *</label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           class="form-control" 
                           required
                           placeholder="Например: Завтраки">
                </div>
                
                <div class="form-group">
                    <label for="color" class="form-label">Цвет *</label>
                    <div class="color-picker">
                        <input type="color" 
                               id="color" 
                               name="color" 
                               value="#FF6B6B"
                               class="form-control">
                        <input type="text" 
                               id="color-text" 
                               value="#FF6B6B"
                               class="form-control"
                               style="font-family: monospace;"
                               readonly>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Создать категорию
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Список категорий -->
    <div class="table-container">
        @if($categories->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-tags fa-3x"></i>
                </div>
                <h3>Категории не найдены</h3>
                <p>Добавьте первую категорию</p>
            </div>
        @else
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Цвет</th>
                        <th>Рецептов</th>
                        <th>Дата создания</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>
                            <strong>{{ $category->name }}</strong>
                            <div class="category-slug">slug: {{ $category->slug }}</div>
                        </td>
                        <td>
                            <div class="color-display">
                                <div class="color-box" style="background: {{ $category->color }};"></div>
                                <span>{{ $category->color }}</span>
                            </div>
                        </td>
                        <td>{{ $category->recipes_count }}</td>
                        <td>{{ $category->created_at->format('d.m.Y') }}</td>
                        <td>
                            <div class="table-actions">
                                <button type="button" 
                                        class="btn-icon edit" 
                                        title="Редактировать"
                                        onclick="editCategory({{ $category }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.categories.delete', $category) }}" 
                                      method="POST" 
                                      style="display: inline;"
                                      onsubmit="return confirm('Удалить категорию? Это действие нельзя отменить.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn-icon delete" 
                                            title="Удалить"
                                            {{ $category->recipes_count > 0 ? 'disabled' : '' }}>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <!-- Пагинация -->
            <div class="pagination">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Модальное окно редактирования -->
<div id="editModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Редактировать категорию</h3>
            <button type="button" class="modal-close" onclick="closeModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="edit_name" class="form-label">Название категории</label>
                    <input type="text" 
                           id="edit_name" 
                           name="name" 
                           class="form-control" 
                           required>
                </div>
                <div class="form-group">
                    <label for="edit_color" class="form-label">Цвет</label>
                    <div class="color-picker">
                        <input type="color" 
                               id="edit_color" 
                               name="color" 
                               class="form-control">
                        <input type="text" 
                               id="edit_color_text" 
                               class="form-control"
                               style="font-family: monospace;"
                               readonly>
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Сохранить изменения
                    </button>
                    <button type="button" class="btn btn-outline" onclick="closeModal()">
                        Отмена
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.color-picker {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.color-picker input[type="color"] {
    width: 50px;
    height: 50px;
    padding: 0;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.color-display {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.color-box {
    width: 20px;
    height: 20px;
    border-radius: 3px;
    border: 1px solid #ddd;
}

.category-slug {
    font-size: 0.85rem;
    color: #666;
    margin-top: 0.2rem;
}

/* Модальное окно */
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.modal-content {
    background: white;
    border-radius: 8px;
    width: 500px;
    max-width: 90%;
    max-height: 90%;
    overflow-y: auto;
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.modal-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: #666;
}

.modal-body {
    padding: 1.5rem;
}
</style>
@endsection

@section('scripts')
<script>
// Обработка выбора цвета
document.getElementById('color').addEventListener('input', function() {
    document.getElementById('color-text').value = this.value;
});

document.getElementById('edit_color').addEventListener('input', function() {
    document.getElementById('edit_color_text').value = this.value;
});

// Редактирование категории
function editCategory(category) {
    const modal = document.getElementById('editModal');
    const form = document.getElementById('editForm');
    
    // Заполняем форму данными
    document.getElementById('edit_name').value = category.name;
    document.getElementById('edit_color').value = category.color;
    document.getElementById('edit_color_text').value = category.color;
    
    // Устанавливаем action формы
    form.action = `/admin/categories/${category.id}`;
    
    // Показываем модальное окно
    modal.style.display = 'flex';
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

// Закрытие модального окна при клике вне его
window.addEventListener('click', function(event) {
    const modal = document.getElementById('editModal');
    if (event.target === modal) {
        closeModal();
    }
});
</script>
@endsection