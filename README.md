# Student Manager Plugin

Plugin WordPress quan ly sinh vien theo yeu cau bai tap.

## Chuc nang

- Dang ky Custom Post Type: `Sinh vien`
- Ho tro `title` (Ho ten) va `editor` (Tieu su/Ghi chu)
- Meta Box thong tin bo sung:
  - MSSV (text)
  - Lop/Chuyen nganh (dropdown: CNTT, Kinh te, Marketing)
  - Ngay sinh (date)
- Luu du lieu an toan bang Nonce + sanitize
- Shortcode hien thi danh sach:
  - `[danh_sach_sinh_vien]`

## Cau truc thu muc

```text
student-manager/
├─ student-manager.php
├─ README.md
├─ includes/
│  ├─ class-sm-cpt.php
│  └─ class-sm-shortcode.php
└─ assets/
   └─ css/
      └─ student-manager.css
```

## Cai dat

1. Copy thu muc `student-manager` vao `wp-content/plugins/`
2. Vao WordPress Admin > Plugins > Activate `Student Manager`
3. Tao mot Page va chen shortcode:
   - `[danh_sach_sinh_vien]`

## Anh chup ket qua

Dat anh vao thu muc `screenshots/` va cap nhat duong dan ben duoi:

```md
![Backend CPT](screenshots/backend-cpt.png)
![Meta Box](screenshots/meta-box.png)
![Shortcode Table](screenshots/shortcode-table.png)
```

## File nop

- `student-manager.zip` (file nen plugin)
- Link git code hoan chinh
- README co anh chup ket qua

