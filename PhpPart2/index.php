<?php
    $menu = [
        [
            "nama" => "Beranda"
        ],
        [
            "nama" => "Berita",
            "subMenu" => [
                [
                    "nama" => "Wisata",
                    "subMenu" => [
                        [
                            "nama" => "Pantai"
                        ],
                        [
                            "nama" => "Gunung"
                        ]
                    ]
                ],
                [
                    "nama" => "Kuliner"
                ],
                [
                    "nama" => "Hiburan"
                ]
            ]
        ],
        [
            "nama" => "Tentang"
        ],
        [
            "nama" => "Kontak"
        ],
    ];

    function tampilkanMenuBertingkat (array $menu) {
        echo "<ul>";
        foreach ($menu as $key => $item) {
            echo "<li>{$item['nama']}</li>";
            if (isset($item['subMenu'])) {
                echo "<ul>";
                foreach ($item['subMenu'] as $key => $subItem) {
                    echo "<li>{$subItem['nama']}</li>";
                    if(isset($subItem['subMenu'])) {
                        echo "<ul>";
                        foreach ($subItem['subMenu'] as $key => $subSubItem) {
                            echo "<li>{$subSubItem['nama']}</li>";
                        }
                        echo "</ul>";
                    }
                }
                echo "</ul>";
            }
        }
        echo "</ul>";
    }

    tampilkanMenuBertingkat($menu);
?>