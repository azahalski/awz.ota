# Архитектура модуля
<!-- arch-start -->

## 1. Структура классов

### Awz\Ota\Access

| Класс            | Описание                                                      |
|------------------|---------------------------------------------------------------|
| Handlers         | Содержит обработчии (например расчет кодов прав)              |
| AccessController | Контроллер для проверки прав доступа в своих модулях          |

### Awz\Ota\Access\Tables

Таблицы в базе данных

| Класс             | Описание |
|-------------------|----------|
| PermissionTable   |          |
| RoleTable         |          |
| RoleRelationTable |          |

### Awz\Ota\Access\Entity

| Класс   | Описание |
|---------|----------|
| User    |          |

### Awz\Ota\Access\Component

| Класс                 | Описание |
|-----------------------|----------|
| ConfigPermissions     |          |

### Awz\Ota\Access\EntitySelectors

| Класс | Описание |
|-------|----------|
| Group |          |
| User  |          |

### Awz\Ota\Access\Model

| Класс     | Описание |
|-----------|----------|
| BaseModel |          |
| UserModel |          |

### Awz\Ota\Access\Permission

| Класс                | Описание |
|----------------------|----------|
| ActionDictionary     |          |
| PermissionDictionary |          |
| RoleDictionary       |          |
| RoleUtil             |          |
| RuleFactory          |          |

### Awz\Ota\Access\Permission\Rules

| Класс                  | Описание |
|------------------------|----------|
| RightEdit              |          |
| RightView              |          |
| SettEdit               |          |
| SettView               |          |

## 2. Структура - Классы для кастомизации

### Awz\Ota\Access\Custom

Справочники констант и логика для компонента управления прав

| Класс                     | Описание |
|---------------------------|----------|
| ActionDictionary          |          |
| ComponentConfig           |          |
| Helper                    |          |
| PermissionDictionary      |          |
| RoleDictionary            |          |

### Awz\Ota\Access\Custom\Rules

Содержатся сгенерированные классы прав

| Класс          | Описание |
|----------------|----------|
| Example        |          |

## 3. Структура - компонент сохранения прав

/bitrix/modules/awz.ota/install/components/module.config.permissions

## 4. Структура - таблицы базы данных

/bitrix/modules/awz.ota/install/db/mysql/access.sql<br>
/bitrix/modules/awz.ota/install/db/pgsql/access.sql<br>
/bitrix/modules/awz.ota/install/db/mysql/unaccess.sql
/bitrix/modules/awz.ota/install/db/pgsql/unaccess.sql

<!-- arch-end -->