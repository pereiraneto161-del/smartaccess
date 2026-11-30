const int botao1 = 2;
const int botao2 = 3;
const int botao3 = 5;
const int botao4 = 6; // Botao verde (confirmar)

const int ledVerde = 8;
const int ledVermelho = 9;
const int buzzer = 10;

const String SENHA_CORRETA = "123"; // Altere aqui se quiser outra senha
String senhaDigitada = "";

void setup() {
  Serial.begin(9600);

  pinMode(botao1, INPUT_PULLUP);
  pinMode(botao2, INPUT_PULLUP);
  pinMode(botao3, INPUT_PULLUP);
  pinMode(botao4, INPUT_PULLUP);

  pinMode(ledVerde, OUTPUT);
  pinMode(ledVermelho, OUTPUT);
  pinMode(buzzer, OUTPUT);

  digitalWrite(ledVerde, LOW);
  digitalWrite(ledVermelho, LOW);

  Serial.println("SmartAccess pronto! Digite a senha (1, 2, 3) e aperte o verde (4).");
}

void loop() {
  if (digitalRead(botao1) == LOW) {
    registrarDigito("1");
  }

  if (digitalRead(botao2) == LOW) {
    registrarDigito("2");
  }

  if (digitalRead(botao3) == LOW) {
    registrarDigito("3");
  }

  if (digitalRead(botao4) == LOW) {
    verificarSenha();
  }
}

void registrarDigito(String digito) {
  senhaDigitada += digito;
  Serial.print("Digitado: ");
  Serial.println(senhaDigitada);

  // Feedback rapido ao apertar numero
  digitalWrite(ledVerde, HIGH);
  tone(buzzer, 1000);
  delay(120);
  digitalWrite(ledVerde, LOW);
  noTone(buzzer);

  delay(220); // Evita contar o mesmo clique varias vezes
}

void verificarSenha() {
  delay(220); // Debounce do botao verde

  if (senhaDigitada == SENHA_CORRETA) {
    Serial.println("Senha correta!");
    acessoPermitido();
  } else {
    Serial.println("Senha incorreta!");
    acessoNegado();
  }

  senhaDigitada = ""; // Limpa para a proxima tentativa
}

void acessoPermitido() {
  digitalWrite(ledVermelho, LOW);

  // Apita e pisca LED verde 2 vezes
  for (int i = 0; i < 2; i++) {
    digitalWrite(ledVerde, HIGH);
    tone(buzzer, 1500);
    delay(180);

    digitalWrite(ledVerde, LOW);
    noTone(buzzer);
    delay(180);
  }
}

void acessoNegado() {
  digitalWrite(ledVerde, LOW);

  // Apita e pisca LED vermelho varias vezes (6 bipes)
  for (int i = 0; i < 6; i++) {
    digitalWrite(ledVermelho, HIGH);
    tone(buzzer, 400);
    delay(130);

    digitalWrite(ledVermelho, LOW);
    noTone(buzzer);
    delay(130);
  }
}
