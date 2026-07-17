#include <stdio.h>
#include <string.h>

int main()
{
    char plain[100], cipher[100], decrypt[100];
    char alpha[] = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    char key[]   = "QWERTYUIOPASDFGHJKLZXCVBNM";
    int i, j;

    // Input
    printf("Enter Plain Text (CAPITAL letters): ");
    gets(plain);

    // Encryption
    for(i = 0; plain[i] != '\0'; i++)
    {
        for(j = 0; j < 26; j++)
        {
            if(plain[i] == alpha[j])
            {
                cipher[i] = key[j];
                break;
            }
        }
    }
    cipher[i] = '\0';

    printf("Encrypted Text: %s\n", cipher);

    // Decryption
    for(i = 0; cipher[i] != '\0'; i++)
    {
        for(j = 0; j < 26; j++)
        {
            if(cipher[i] == key[j])
            {
                decrypt[i] = alpha[j];
                break;
            }
        }
    }
    decrypt[i] = '\0';

    printf("Decrypted Text: %s\n", decrypt);
getch();
    
}
