#include <stdio.h>
#include <conio.h>

int mod26(int x) {
    return (x % 26 + 26) % 26;
}

int main() {
    int key[2][2], invKey[2][2];
    int det, invDet;
    char text[3], cipher[3], decrypted[3];
    int p[2], c[2], i;

    printf("Enter 2 letters plain text (CAPITAL): ");
    scanf("%s", text);

    printf("Enter 2x2 key matrix:\n");
    for(i = 0; i < 2; i++)
        scanf("%d %d", &key[i][0], &key[i][1]);

    /* Encryption */
    p[0] = text[0] - 'A';
    p[1] = text[1] - 'A';

    c[0] = mod26(key[0][0]*p[0] + key[0][1]*p[1]);
    c[1] = mod26(key[1][0]*p[0] + key[1][1]*p[1]);

    cipher[0] = c[0] + 'A';
    cipher[1] = c[1] + 'A';
    cipher[2] = '\0';

    printf("Encrypted Text: %s\n", cipher);

    /* Decryption */
    det = key[0][0]*key[1][1] - key[0][1]*key[1][0];
    det = mod26(det);

    for(i = 1; i < 26; i++) {
        if(mod26(det * i) == 1) {
            invDet = i;
            break;
        }
    }

    invKey[0][0] =  mod26( key[1][1] * invDet);
    invKey[0][1] =  mod26(-key[0][1] * invDet);
    invKey[1][0] =  mod26(-key[1][0] * invDet);
    invKey[1][1] =  mod26( key[0][0] * invDet);

    p[0] = mod26(invKey[0][0]*c[0] + invKey[0][1]*c[1]);
    p[1] = mod26(invKey[1][0]*c[0] + invKey[1][1]*c[1]);

    decrypted[0] = p[0] + 'A';
    decrypted[1] = p[1] + 'A';
    decrypted[2] = '\0';

    printf("Decrypted Text: %s\n", decrypted);

    getch();   // keeps output screen open
    return 0;
}
