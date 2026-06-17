<?php

function createBlock($product_id,$data,$prev_hash){

    $block = [
        "product_id"=>$product_id,
        "data"=>$data,
        "timestamp"=>time(),
        "prev_hash"=>$prev_hash
    ];

    return hash("sha256",json_encode($block));
}

?>