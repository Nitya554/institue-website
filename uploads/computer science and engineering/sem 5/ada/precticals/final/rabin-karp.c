//PRACTICAL-20,rabin-karp algorithm.
//230450131006,Bhagat Mehjabin
#include <stdio.h>
#include <string.h>

void rabinKarp(char txt[],char pat[],int q){
	int d=256; 
	int m=strlen(pat);
	int n=strlen(txt);
	int i,j;
	int p=0; 
	int t=0;
	int h=1;
	for(i=0;i<m-1;i++)
		h=(h*d)%q;
	for(i=0;i<m;i++){
		p=(d*p+pat[i])%q;
		t=(d*t+txt[i])%q;
	}

	for(i=0;i<=n-m;i++){
       	if(p==t){ 	
			for(j=0;j<m;j++){
              		if(txt[i + j] !=pat[j])
                    			break;
            		}
			if(j==m){ 
				printf("Pattern found after shift %d\n", i);
				printf("Matched pattern: ");
				for(j=0;j<m;j++)
					printf("%c",txt[i + j]);
				printf("\n");
				break; // stop after first match
            		}
       	}
       
       	if(i<n-m) {
       		t=(d*(t-txt[i]*h)+txt[i+m])%q;
       	if(t<0)
       		t += q;
       	}
    	}
}

int main() {
	char txt[100],pat[50];
	int q = 101; 
	printf("Enter the text:\n");
	scanf("%s", txt);
    	printf("Enter the pattern:\n");
    	scanf("%s", pat);

    	rabinKarp(txt, pat, q);

    	return 0;
}

