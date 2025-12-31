cd C:\xampp\htdocs\citygrosir
curl -k -X POST http://localhost:6969/citygrosir/login/authLogin -H 'Content-Type: application/json' -c ./auth_cookie -d "Username=super&Password=Hardware888"
curl http://localhost:6969/citygrosir/products/updateProduk -b ./auth_cookie
curl http://localhost:6969/citygrosir/products/updateProdukSmi -b ./auth_cookie
curl http://localhost:6969/citygrosir/products/updateItemPromo -b ./auth_cookie
curl http://localhost:6969/citygrosir/products/updateItemPromoSmi -b ./auth_cookie
