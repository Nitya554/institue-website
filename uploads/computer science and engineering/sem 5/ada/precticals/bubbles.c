#include<stdio.h>
#define MAX_SIZE 1000
	int n,i,j,temp,comp=0,k,flag=0;
	int a[MAX_SIZE]; 
	
	int main()
{
int choice;

	printf("Enter size of Array");
	scanf("%d",&n);	
	int a[n];
	
	printf("Enter elements\n");
	for(i=0;i<n;i++)

	{
		scanf("%d",&a[i]);
	}
	printf("Enter your choice");
	scanf("%d",&choice);
	switch(choice)
	{
		case 1:
			classical(a,n);
			break;
			case 2:
				semiopti(a,n);
			break;
				case 3:
					opti(a,n);
				break;
					default:
						printf("Choose correct choice");
						
}
return 0;
}
classical(int a[], int n)
{
		for(i=0;i<n-1;i++)
	{
			printf("\npasses are: %d",i+1);
			printf("\n");
		for(j=0;j<n-1;j++)
		{
			comp++;
			
			if ( a[j] > a[j+1])
			{
				temp=a[j];
				a[j]=a[j+1];
				a[j+1]=temp;
			
			}
			for(k=0;k<n;k++){
					printf(" %d \t",a[k]);
			}
	
		printf("\n");
		}
		
	}

	printf("\nNumber of comparision: %d ",comp);

	printf("\nSorted array ");
	for(i=0;i<n;i++)
	{
		printf("%d ", a[i]);
	}
}
semiopti(int a[], int n)
{
		for(i=0;i<n-1;i++)
	{
			printf("\npasses are: %d",i+1);
			printf("\n");
		for(j=0;j<n-1-i;j++)
		{
			comp++;
			
			if ( a[j] > a[j+1])
			{
				temp=a[j];
				a[j]=a[j+1];
				a[j+1]=temp;
			
			}
			for(k=0;k<n;k++){
					printf(" %d \t",a[k]);
			}
	
		printf("\n");
		}
		
	}

	printf("\nNumber of comparision: %d ",comp);

	printf("\nSorted array ");
	for(i=0;i<n;i++)
	{
		printf("%d ", a[i]);
	}
}


 opti(int a[], int n)
{

	for(i=0;i<n-1;i++)
	{
		printf("\npasses are: %d",i+1);
		printf("\n");
		for(j=0;j<n-1-i;j++)
		{
			comp++;
			if(a[j] > a[j+1])
			{
				temp=a[j];
			a[j]=a[j+1];
				a[j+1]=temp;
				flag=1;
			}
			for(k=0;k<n;k++)
	
		printf(" %d \t",a[k]);
		printf("\n");
		
		}
		if(flag==0)
		break;
		
	}

	printf("\nNumber of comparision: %d ",comp);

	printf("\nSorted array ");
	for(i=0;i<n;i++)
	{
		printf("%d ", a[i]);
	}
}

