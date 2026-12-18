<?php
function obter_imagem($imagem) {
    if (filter_var($imagem, FILTER_VALIDATE_URL)) {
        return $imagem;
    }

    if ($imagem != "" && file_exists("uploads/" . $imagem)) {
        return "uploads/" . $imagem;
    }

    return "";
}
