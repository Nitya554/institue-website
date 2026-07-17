#include <stdio.h>
#include <string.h>

int main()
{
    char p[100], c[100], d[100];
    char a[] = {'A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P','Q','R','S','T','U','V','W','X','Y','Z'};
    char b[] = {'Q','W','E','R','T','Y','U','I','O','P','A','S','D','F','G','H','J','K','L','Z','X','C','V','B','N','M'};
    int i, j;

    printf("Enter Plain Text: ");
    gets(p);

    // Encryption
    for(i=0;p[i]=0;i++)
    {
        for(j=0;j<a;j++)
        {
            if(p[i] == a[j])
            {
                c[i] = b[j];
            }
        }
    }
    printf("Encrypted Text: %s\n", c);
    return 0;
}
