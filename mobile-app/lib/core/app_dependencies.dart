import '../core/api_client.dart';
import '../data/repositories/auth_repository.dart';
import '../data/repositories/chat_repository.dart';
import '../data/repositories/courier_repository.dart';
import '../data/repositories/customer_repository.dart';
import '../data/repositories/public_repository.dart';

class AppDependencies {
  AppDependencies({ApiClient? apiClient}) : api = apiClient ?? ApiClient() {
    auth = AuthRepository(api);
    publicRepo = PublicRepository(api);
    customer = CustomerRepository(api);
    courier = CourierRepository(api);
    chat = ChatRepository(api);
  }

  final ApiClient api;
  late final AuthRepository auth;
  late final PublicRepository publicRepo;
  late final CustomerRepository customer;
  late final CourierRepository courier;
  late final ChatRepository chat;
}
