# Postman Import

1. Import `TransportOfGoods-v1.postman_collection.json`.
2. Import `TransportOfGoods-v1-local.postman_environment.json`.
3. Select the environment `Transport Of Goods API v1 - Local`.
4. Run `Auth -> POST Login` first.  
   It stores `access_token` automatically in collection variables.
5. Run other endpoints.

Default login:
- `username`: `super`
- `password`: `Password123!`

Base URL:
- `http://127.0.0.1:8000`
