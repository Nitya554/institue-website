//PRACTICAL-20,naive string
//230450131006,Bhagat Mehjabin
#include<stdio.h>
#include<string.h>

int main(){
	char text[100],patt[50];
	int n,m,i,j;
	printf("enter the text:");
	gets(text);
	
	printf("enter the pattern:");
	gets(patt);
	
	n=strlen(text);
	m=strlen(patt);
	
	for(i=0; i<n-m; i++){
		for(j=0;j<m; j++){
			if (patt[j]!=text[i+j])
				break;
			
		}
		if(j==m){
		printf("Pattern found after shift %d\n", i);
		printf("Matched pattern: ");
		for(j=0;j<m;j++)
			printf("%c", text[i + j]);
		printf("\n");
		break;
		}
	}
	return 0;
}
