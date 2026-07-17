#include <stdio.h>
#include <string.h>
#include <conio.h>

void encrypt(char plain[], char key[], char cipher[]) {
    int i;
    for (i = 0; plain[i] != '\0'; i++) {
        cipher[i] = ((plain[i] - 'A') + (key[i % strlen(key)] - 'A')) % 26 + 'A';
    }
    cipher[i] = '\0';
}

void decrypt(char cipher[], char key[], char plain[]) {
    int i;
    for (i = 0; cipher[i] != '\0'; i++) {
        plain[i] = ((cipher[i] - 'A') - (key[i % strlen(key)] - 'A') + 26) % 26 + 'A';
    }
    plain[i] = '\0';
}

int main() {
    char plain[100], key[50], cipher[100], decrypted[100];

    printf("Enter Plain Text (CAPITAL LETTERS): ");
    scanf("%s", plain);

    printf("Enter Key (CAPITAL LETTERS): ");
    scanf("%s", key);

    encrypt(plain, key, cipher);
    printf("Encrypted Text: %s\n", cipher);

    decrypt(cipher, key, decrypted);
    printf("Decrypted Text: %s\n", decrypted);

    getch();   // ?? THIS STOPS SCREEN FROM CLOSING
    return 0;
}
